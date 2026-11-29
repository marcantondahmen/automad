#!/bin/bash

set -euo pipefail

if [ -z "${BOT_TOKEN:-}" ]; then
	echo "BOT_TOKEN is not set. Skipping workflow ..."
	exit 1
fi

git config --global url.https://x-access-token:${BOT_TOKEN}@github.com/.insteadOf https://github.com/
git config --global user.name "${GITHUB_ACTOR}"
git config --global user.email "${GITHUB_ACTOR}@users.noreply.github.com"
git config --global advice.detachedHead false

cd ..

baseDir=$(pwd)
srcDir="$baseDir/src"
distDir="$baseDir/dist"

echo '---------------------------------------------------------------------------'
echo "Cloning source repository ..."
git clone https://github.com/marcantondahmen/automad.git "$srcDir"
cd "$srcDir"

git fetch --tags

srcVersion=$(git describe --tags "$(git rev-list --tags --max-count=1)")
echo "Latest source version: $srcVersion"

git checkout "$srcVersion"
git status

echo "Cloning dist repository ..."
git clone https://github.com/automadcms/automad-dist.git "$distDir"
cd "$distDir"

if git ls-remote --tags --exit-code origin "refs/tags/$srcVersion" >/dev/null; then
	echo "Tag $srcVersion already exists. Nothing to do."
	exit 0
fi

echo "Version $srcVersion ..."

cd "$srcDir"

echo '---------------------------------------------------------------------------'
echo "Building from source ..."
npm install --loglevel=error
npm run build

echo '---------------------------------------------------------------------------'
echo "Installing PHP dependencies ..."

composer install
(cd lib && composer install)

cd "$distDir"

branch="v${srcVersion%%.*}"

echo '---------------------------------------------------------------------------'
echo "Target Branch: $branch"

git fetch origin
git switch "$branch" || git switch -c "$branch"

echo "Syncing changes ..."

rsync \
	-rcvh \
	--delete \
	--stats \
	--exclude=.git \
	--exclude=automad/src/client \
	--exclude=automad/tests \
	"$srcDir/automad" \
	"$srcDir/cache" \
	"$srcDir/config" \
	"$srcDir/lib" \
	"$srcDir/packages" \
	"$srcDir/pages" \
	"$srcDir/shared" \
	"$srcDir/vendor" \
	"$srcDir/.htaccess" \
	"$srcDir/composer.json" \
	"$srcDir/composer.lock" \
	"$srcDir/index.php" \
	"$srcDir/LICENSE.md" \
	"$distDir"

echo "$srcVersion" >VERSION
echo ".gitattributes export-ignore" >.gitattributes
echo ".github export-ignore" >>.gitattributes
echo "VERSION export-ignore" >>.gitattributes

echo '---------------------------------------------------------------------------'
echo 'Commit and push'

git add .

if git diff --cached --quiet; then
	echo "No changes to commit, tagging existing HEAD ..."
else
	git commit -m "build version $srcVersion"
fi

git tag -a -m "v$srcVersion" "$srcVersion"

git checkout master
git merge "$branch" --ff -m "merge branch $branch"

for attempt in 1 2 3; do
	if git push --atomic origin "$branch" master "refs/tags/$srcVersion"; then
		break
	fi

	if [ "$attempt" -eq 3 ]; then
		echo "Push failed after $attempt attempts."
		exit 1
	fi

	echo "Push failed, retrying in 10 seconds ..."
	sleep 10
done
