#!/bin/bash

# Copy this repo to a temporary directory, set an outdated version number
# and serve the copy in order to test system updates end-to-end without
# touching the repo itself.

TEST_DIR="/tmp/automad-update-test"
URL="localhost:8888"

echo -e "\n  \033[0;34m Syncing repo to \033[0;35m$TEST_DIR\033[0m"

rsync -a \
	--exclude='/.git' \
	--exclude='/.github' \
	--exclude='/node_modules' \
	--exclude='/cache' \
	--exclude='/docker' \
	--exclude='*.phar' \
	--exclude='.claude' \
	--exclude='.history' \
	--exclude='.DS_Store' \
	--exclude='/.no-updates' \
	--exclude='/.php-server.*' \
	--include='/pages/' \
	--include='/pages/data' \
	--exclude='/pages/*' \
	./ "$TEST_DIR/"

echo -e "  \033[0;34m Setting sitename to \033[0;35mUpdate Test\033[0m"

php -r '
$file = $argv[1];
$data = json_decode(file_get_contents($file));
$data->published->sitename = "Update Test";
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
' "$TEST_DIR/shared/data"

echo -e "  \033[0;34m Setting version to \033[0;35m2.0.0-alpha.0\033[0m"

sed -i.bak "s/const VERSION = '[^']*'/const VERSION = '2.0.0-alpha.0'/" "$TEST_DIR/automad/src/server/App.php"
rm "$TEST_DIR/automad/src/server/App.php.bak"

cd "$TEST_DIR"

echo -e "\n  \033[0;32m Dashboard is running at \033[0;35mhttp://$URL/dashboard\033[0m\n"

php -S "$URL"
