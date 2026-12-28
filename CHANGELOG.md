# Changelog

## [v2.0.0-beta.80](https://github.com/marcantondahmen/automad/commit/775fa97d4d0b4414c2d96426f85955ed6c94abcb)

Mon, 28 Dec 2026 13:04:46 +0100

### Bugfixes

- fix listing of installed private repositories ([775fa97d4](https://github.com/marcantondahmen/automad/commit/775fa97d4d0b4414c2d96426f85955ed6c94abcb))

## [v2.0.0-beta.79](https://github.com/marcantondahmen/automad/commit/78c9cf781c05e769409022f43cf9efe4f0eb0423)

Sun, 27 Dec 2026 17:28:53 +0100

### New Features

- add option to disable installation of private packages ([c5bfd78ec](https://github.com/marcantondahmen/automad/commit/c5bfd78ec67f640a1ef733e848d3c0d9c7fd6710))
- add upload and curl file size limits ([e34aaf494](https://github.com/marcantondahmen/automad/commit/e34aaf494428a0b46b70deb0aabf68a35e5c597b))
- import files straight to disk and improve error messages ([8150a54d0](https://github.com/marcantondahmen/automad/commit/8150a54d05039748a616cca9d8529fccccd40f27))
- improve stability of system updates ([b7469db24](https://github.com/marcantondahmen/automad/commit/b7469db2436346c2299ca0ebc12211ba16af5879))
- keep the latest 10 page revisions for each interval ([035d013f6](https://github.com/marcantondahmen/automad/commit/035d013f6e401ad6a501907f35bfe1be8181f31e))
- remove dependency from external package installer composer plugin ([9e452eb0b](https://github.com/marcantondahmen/automad/commit/9e452eb0b7285ca7d20cd2aa7f527a674af7d2e8))

### Bugfixes

- fix decoding of custom cookie consent labels ([0419dd86d](https://github.com/marcantondahmen/automad/commit/0419dd86dc10fae583015e9accaf68d65df66079))
- fix meta tag injection when head has attributes ([5835cf6c5](https://github.com/marcantondahmen/automad/commit/5835cf6c54c9374c275b0339636ee66521eb23b5))
- remove old mcp card urls ([b805f5c52](https://github.com/marcantondahmen/automad/commit/b805f5c5218481416825d7201d14797e0afc8ed1))

## [v2.0.0-beta.78](https://github.com/marcantondahmen/automad/commit/e35e5caddb6dd02388f1e84bd295c21ade1779c3)

Thu, 10 Dec 2026 23:02:36 +0100

### New Features

- add last modified date to sitemap entries ([ae55723cb](https://github.com/marcantondahmen/automad/commit/ae55723cb00a738c29fa2c08f771a75067dc771f))
- add noscript img tags for image blocks ([8d0382206](https://github.com/marcantondahmen/automad/commit/8d03822064b8cb176a60d7f5a15a94f8434937f6))
- improve markdown content ([bb9c93a4c](https://github.com/marcantondahmen/automad/commit/bb9c93a4c303b580e217a2fc0ff390b9b9e132e5))
- migrate mcp server card ([19561b183](https://github.com/marcantondahmen/automad/commit/19561b18343ab662cf7b3c9f6f8b8d1a956e0fbf))

### Bugfixes

- fix inline code in markdown output ([eb1a187ef](https://github.com/marcantondahmen/automad/commit/eb1a187ef99a753d5dcfc575eb8fbd4bafdcdc9b))
- keep query strings when removing trailing slashes from urls ([3198c91c4](https://github.com/marcantondahmen/automad/commit/3198c91c47df619dcf90a99282782f2f7c408c04))

## [v2.0.0-beta.77](https://github.com/marcantondahmen/automad/commit/9717617cdb80768e33e87192e9ef278306e04e14)

Thu, 10 Dec 2026 21:52:30 +0100

### Bugfixes

- remove curl user agent from content format negotiation and improve agent markdown content discovery ([4f62da41f](https://github.com/marcantondahmen/automad/commit/4f62da41fe858d045726b0de81977865390ba422))
- sanitize page paths ([b706a6ba7](https://github.com/marcantondahmen/automad/commit/b706a6ba78c26f29b3fd16aac1852a15df30320a))

## [v2.0.0-beta.76](https://github.com/marcantondahmen/automad/commit/575852e474a0e500df3f90738bf25d257824de8a)

Thu, 10 Dec 2026 19:50:43 +0100

### New Features

- add mcp support for class and id block attributes, custom css and shared settings ([3be64b134](https://github.com/marcantondahmen/automad/commit/3be64b13473ded5fb5c6580b0f6b9f6cb351a8ec))
- default to markdown as page format when user agent is curl ([f9109b29c](https://github.com/marcantondahmen/automad/commit/f9109b29c53aa4fc8853d83b7901ac41f8f551aa))
- optionally return pages in markdown format if requested by agents ([2a45eb584](https://github.com/marcantondahmen/automad/commit/2a45eb584aa11a9fff8e9c6b55632c234d9b02d0))
- replace codeflask with own code editor class ([b5e83bdb2](https://github.com/marcantondahmen/automad/commit/b5e83bdb2d6307686445eb64bf80bc78c07a0b9f))
- return markdown instead of plain text in mcp page read tool ([bd26284c0](https://github.com/marcantondahmen/automad/commit/bd26284c07c519d155c19666bd007503a106ef77))
- update standard lite theme ([84e69453c](https://github.com/marcantondahmen/automad/commit/84e69453c6bd580f86e190a0fada65549cd3fd18))

### Bugfixes

- fix decoding of html entities in public pagelist controller ([32acc3c63](https://github.com/marcantondahmen/automad/commit/32acc3c6389ff29c62e507b97682ab5b85178fed))
- fix undo and redo issues ([2673908cb](https://github.com/marcantondahmen/automad/commit/2673908cbe597127a93384a11f67afd3de85d9c7))

## [v2.0.0-beta.75](https://github.com/marcantondahmen/automad/commit/3eac243f1db483d9c3141bfcb63a2c7b2bc90dd3)

Fri, 4 Dec 2026 20:46:49 +0100

### New Features

- update demo content ([71622a622](https://github.com/marcantondahmen/automad/commit/71622a62232623d77d9856a5374ff77d715742b5))
- update standard lite theme ([e4fe4f5b3](https://github.com/marcantondahmen/automad/commit/e4fe4f5b33e8b0fc2cbffef3aa1ee02adf199e53))
- update syntax highlighting themes ([da1471368](https://github.com/marcantondahmen/automad/commit/da147136812907d0c05e5ef1e42a4569a33bb2ad))

## [v2.0.0-beta.74](https://github.com/marcantondahmen/automad/commit/adfdfd111476b5d550ee9b45c10904762b983723)

Sun, 29 Nov 2026 18:18:50 +0100

### New Features

- minify rendered page html ([d452dde15](https://github.com/marcantondahmen/automad/commit/d452dde150f6f81174ccf61beef00aedca4b7e90))
- update standard lite theme ([b7e409297](https://github.com/marcantondahmen/automad/commit/b7e4092979c7e5ebc1648c38ca445c4239b9a85f))

## [v2.0.0-beta.73](https://github.com/marcantondahmen/automad/commit/164dc2fcdbf0a84ef1d0f0e3289ad1633b240a59)

Sat, 21 Nov 2026 13:58:11 +0100

### Bugfixes

- fix host header injection in sitemap.xml and robots.txt generation ([1df2e6c9e](https://github.com/marcantondahmen/automad/commit/1df2e6c9ec3a6c9b440fa036bd533ef4e72f25c8))
- fix possibility that co-tenants can read or write tmp files when they own the parent directory ([827d2c749](https://github.com/marcantondahmen/automad/commit/827d2c7491606f3ba0c4ba3a4deb69a849831c4f))
- fix response cache path for tmp dirs that contain uppercase characters ([ee86ff295](https://github.com/marcantondahmen/automad/commit/ee86ff295cff1b9ddb2a789f585c27cf383a0851))

## [v2.0.0-beta.72](https://github.com/marcantondahmen/automad/commit/255f44a71f33d8e795a40a36d88f395926a93b9a)

Mon, 9 Nov 2026 20:26:46 +0100

### Bugfixes

- add support for running docker containers in colima on macos ([0114451f1](https://github.com/marcantondahmen/automad/commit/0114451f1403d431990483c8c2db2ffbc082bf20))
- fix selections in ai assistant ([fd98d69b5](https://github.com/marcantondahmen/automad/commit/fd98d69b527bec38e600618cf83e5aa551677850))
- fix slicing and sorting of revisions in page history ([ade979323](https://github.com/marcantondahmen/automad/commit/ade9793234db07d3540bd3519e81109fa87e7bcc))
- show alert in revision checkout preview if a page has less than two revisions ([786f62c83](https://github.com/marcantondahmen/automad/commit/786f62c83cc4fb50af918ec0311aad5ac00b165f))

## [v2.0.0-beta.71](https://github.com/marcantondahmen/automad/commit/446f25e3ebcd602a9ad6203e9ba64cf721253c11)

Sun, 8 Nov 2026 16:53:03 +0100

### Bugfixes

- hide in-page dock in checkout previews ([e169a0bf7](https://github.com/marcantondahmen/automad/commit/e169a0bf75fb9ae8f0156ba0a5a1061b53d60299))

## [v2.0.0-beta.70](https://github.com/marcantondahmen/automad/commit/4d6e8689ad2951faf89c20f2fa1fa272d3b90a0f)

Sun, 8 Nov 2026 14:45:21 +0100

### New Features

- add option to render page revisions ([c53b23e14](https://github.com/marcantondahmen/automad/commit/c53b23e14c0e8717519e559f18c4aedfbc8f4cfc))
- add revision previews for page history ([6f578a7c1](https://github.com/marcantondahmen/automad/commit/6f578a7c1cf9d13e0cb51a5b052a3e29891b736b))
- improve preview ui ([3cb43c07a](https://github.com/marcantondahmen/automad/commit/3cb43c07aab629c01a7c5333a97a84cf48bb8802))

### Bugfixes

- fix email address rendering in code blocks ([b0ef28733](https://github.com/marcantondahmen/automad/commit/b0ef2873301c84303c5cfda285ba3d76bfb14dc3))
- fix render error when raw block is empty ([70c105767](https://github.com/marcantondahmen/automad/commit/70c105767d9a865a5ef7f974cfcf50f1cea0f1f6))
- remove image slideshow breakpoint defaults ([f52f4e051](https://github.com/marcantondahmen/automad/commit/f52f4e051495bca5be9f0ccf0ca5a77e253b46c4))
- skip email address obfuscation inside input and textarea placeholders ([d117cda63](https://github.com/marcantondahmen/automad/commit/d117cda63c302404a50114cbcffaa7238f62cf9e))

## [v2.0.0-beta.69](https://github.com/marcantondahmen/automad/commit/db67b09c92d6ef9fdad6784b03d87bf44dc4f6fc)

Sat, 31 Oct 2026 19:53:26 +0100

### New Features

- add docker setups for php 8.2 and php 8.6 ([fe5568e78](https://github.com/marcantondahmen/automad/commit/fe5568e78029f737bf50f6950dceeb044248da3e))
- bump php 8.4 in docker setups to php 8.5 ([13b2f43eb](https://github.com/marcantondahmen/automad/commit/13b2f43ebdcfb55e66a279f8904b375aba932bae))
- improve compatibility with php 8.6 ([cace68b6b](https://github.com/marcantondahmen/automad/commit/cace68b6bf7b6e9bcec5a4c42c652272ecafff04))
- improve docker setups ([bd69f6339](https://github.com/marcantondahmen/automad/commit/bd69f6339a9d9dbaf5bbc956ec007f61ffd805c3))

### Bugfixes

- discard any output before rendering error response ([b0653fcc2](https://github.com/marcantondahmen/automad/commit/b0653fcc2a44d0a5542bb1ef360df5b2c963a840))
- fix backwards compatibility with php 8.2 ([c64abff3e](https://github.com/marcantondahmen/automad/commit/c64abff3ef5de94ae68d45bc7e591913d63009cb))
- fix image editor ui issues ([c3ff7ba07](https://github.com/marcantondahmen/automad/commit/c3ff7ba07d0a768b797bd599e9bd202d42a1d24e))
- fix npm warnings ([0a4c041ae](https://github.com/marcantondahmen/automad/commit/0a4c041ae05054b1ceb24e23da2b4e80963f60c6))
- fix removal of private packages in case of auth error ([1b67ec9e9](https://github.com/marcantondahmen/automad/commit/1b67ec9e98f6aad0c8c47fba7e9fd340149e78c9))

## [v2.0.0-beta.68](https://github.com/marcantondahmen/automad/commit/794b1c1707de9149a1146d19dde960213d115fdd)

Sun, 18 Oct 2026 11:58:17 +0200

### New Features

- add option to publish a draft from the preview dialog ([ca4e88116](https://github.com/marcantondahmen/automad/commit/ca4e881168ab31e8f6483f180f23a4eb08012ede))

### Bugfixes

- add option to mcp tools to clear page dates and themes ([7c79f9a11](https://github.com/marcantondahmen/automad/commit/7c79f9a11b090c407e0762b1a1aebbbc76a4c2aa))
- fix escape key not working in previews when user has clicked elements inside iframe ([91ecee364](https://github.com/marcantondahmen/automad/commit/91ecee3645552904870b840956ca7cdf99c9acdf))
- remove decoding of html special chars in header, list, and paragraph blocks ([d6f81b15c](https://github.com/marcantondahmen/automad/commit/d6f81b15c502481edcfae42a988e05ca859af51b))

## [v2.0.0-beta.67](https://github.com/marcantondahmen/automad/commit/63fb36c8cdac6c71ef69b550ad45ec2d7a8e68db)

Sat, 17 Oct 2026 20:21:45 +0200

### Bugfixes

- fix automad prism grammar issue with php code snippets ([3671e12f8](https://github.com/marcantondahmen/automad/commit/3671e12f89c079c67d031486058f609d6f0ac099))
- fix missing json language in code block agent schema ([6bf3bd93b](https://github.com/marcantondahmen/automad/commit/6bf3bd93b963588f4d9dd267930b98954a17829e))
- improve preview ui ([dae25cc6f](https://github.com/marcantondahmen/automad/commit/dae25cc6f5987a78ff2037f7ed550f5d045503f3))

## [v2.0.0-beta.66](https://github.com/marcantondahmen/automad/commit/83c24fd94a588f6ed5b8c6cbe382a0eb1248d1a1)

Sat, 17 Oct 2026 11:50:35 +0200

### Bugfixes

- fix public mcp access ([1deb17282](https://github.com/marcantondahmen/automad/commit/1deb17282ec9b9cceb0c25a23775cbcae5b3cca0))

## [v2.0.0-beta.65](https://github.com/marcantondahmen/automad/commit/e455f527bb4efcf1c015c7f190e5d275c0963f7a)

Thu, 15 Oct 2026 20:58:00 +0200

### Bugfixes

- fix failing ai provider checks during system updates ([a6d39b68b](https://github.com/marcantondahmen/automad/commit/a6d39b68b4126714a968200c29e00a57a712e6d9))

## [v2.0.0-beta.64](https://github.com/marcantondahmen/automad/commit/12a9fe935594bd42a73c75f6f8c5f8698102e612)

Thu, 15 Oct 2026 20:25:45 +0200

### New Features

- accept full page urls as ids when using mcp tools ([82b6343c4](https://github.com/marcantondahmen/automad/commit/82b6343c4649f1f29ecebd5f4c0c3c41f8d19129))
- automatically prune rate limiter entries ([3afdd3d07](https://github.com/marcantondahmen/automad/commit/3afdd3d0799245fe3ae6491b2ea535151dcc7170))
- implement open redirect normalization ([08679505c](https://github.com/marcantondahmen/automad/commit/08679505c4327c7be4adb26b8dd82f289229cd61))
- improve docker setups ([385df3a82](https://github.com/marcantondahmen/automad/commit/385df3a829b472713affd676ca78dc6031a99ee0))
- limit sending of account recovery emails to one per minute per user ([361618c7f](https://github.com/marcantondahmen/automad/commit/361618c7f1288bfd53bd72d727115b526ec75cef))

### Bugfixes

- fix password reset enumeration and timing differences ([9435fbb10](https://github.com/marcantondahmen/automad/commit/9435fbb1007ab6aa5e51515db9ff37eebcb3d0ae))
- hide error trace from visitors ([dc854689f](https://github.com/marcantondahmen/automad/commit/dc854689f90b4ab4a675f64ae8191b40adcf826a))
- migrate password hashing ([e71e3a6a1](https://github.com/marcantondahmen/automad/commit/e71e3a6a1009f1f990783599808d9264e1f86927))
- several small security improvements ([c565550eb](https://github.com/marcantondahmen/automad/commit/c565550eb3cacc04cf857465f34385c7937c667c))

## [v2.0.0-beta.63](https://github.com/marcantondahmen/automad/commit/00a2330edfc10819744825798280f868a64972fa)

Tue, 13 Oct 2026 21:47:17 +0200

### New Features

- add console command to run migrations manually ([3f361b06a](https://github.com/marcantondahmen/automad/commit/3f361b06a6b70ff090460909b562765f86b21e43))
- add optional encryption for php config files that contain secrets as additional layer of protection ([9ce9af3f6](https://github.com/marcantondahmen/automad/commit/9ce9af3f6f4496b25a455ba83631f0b11a2a9f4d))

### Bugfixes

- check final file path against allowed extensions list ([e1eefa7c1](https://github.com/marcantondahmen/automad/commit/e1eefa7c152417b4e611bee4351306847eb78e98))
- detect image type before saving on import ([ac91c26a8](https://github.com/marcantondahmen/automad/commit/ac91c26a8d977a5c56c91b60ae40f933fcc4e09f))
- fix sanitization of server name constant ([e747c8655](https://github.com/marcantondahmen/automad/commit/e747c865599a01f686b978de529ead5dbb24a129))
- make tmp dir not readable for other users ([4984d4d4d](https://github.com/marcantondahmen/automad/commit/4984d4d4d5a6a903c48436ff959b453e5b64f27f))
- only allow http and https protocols in fetch calls ([e275f763d](https://github.com/marcantondahmen/automad/commit/e275f763d0b09886ce682d4ab64e42803384c74f))

## [v2.0.0-beta.62](https://github.com/marcantondahmen/automad/commit/45addf8e3af8393b1d735635597d6786cfd2f0d1)

Mon, 12 Oct 2026 20:23:33 +0200

### Bugfixes

- add version to response cache hash ([db60d91ab](https://github.com/marcantondahmen/automad/commit/db60d91ab064c60e61bd0ecb3c36379a70105127))

## [v2.0.0-beta.61](https://github.com/marcantondahmen/automad/commit/be0fddb458b13077fd97a1fbd8794d621a59fc1a)

Mon, 12 Oct 2026 19:58:08 +0200

### Bugfixes

- pin composer platform to php 8.2 ([fda88aeb2](https://github.com/marcantondahmen/automad/commit/fda88aeb2fd7281a3faf30f9d904218bb1331929))

## [v2.0.0-beta.60](https://github.com/marcantondahmen/automad/commit/12d9864e6fddabc6b76760eaeb77c41eb16ade0f)

Mon, 12 Oct 2026 19:33:19 +0200

### New Features

- add draft preview modals ([4b21d9306](https://github.com/marcantondahmen/automad/commit/4b21d930627f80ba18e20094a9dfefd5a2c51dfd))
- add mcp server ([0fd50889b](https://github.com/marcantondahmen/automad/commit/0fd50889b04de117ec3d381607d96ccd5e93b599))

### Bugfixes

- fix exposed config files content ([9ba4741dc](https://github.com/marcantondahmen/automad/commit/9ba4741dced90feffa970d285b17a00c47abb588))
- sanitize server names in meta data and cache directory names ([edda319c1](https://github.com/marcantondahmen/automad/commit/edda319c15e01b3bdf49183033b27226cad1d091))

## [v2.0.0-beta.59](https://github.com/marcantondahmen/automad/commit/dcada3319daa4e00647c2e3022ed9ff89209c533)

Sun, 20 Sep 2026 10:00:20 +0200

### Bugfixes

- fix search errors with incomplete mail form block ([55ca50aaf](https://github.com/marcantondahmen/automad/commit/55ca50aaf591a7d70e10f27134e1475d5eb70be8))

## [v2.0.0-beta.58](https://github.com/marcantondahmen/automad/commit/1272edbbc54a8b9634fe0759d2a12fdb26a825ce)

Mon, 14 Sep 2026 20:45:02 +0200

### New Features

- change api request content type to json ([a8eef1718](https://github.com/marcantondahmen/automad/commit/a8eef171890c695f4ff2c9317597789d0231c045))

### Bugfixes

- fix block handle position in in-page edit mode ([2317e2c53](https://github.com/marcantondahmen/automad/commit/2317e2c537f550144a001e6c9bc4e9a00ba2fd50))
- fix download option not working in file card dropdown ([d3eae49d2](https://github.com/marcantondahmen/automad/commit/d3eae49d2636c2ade4a441572a68dba0e76339f6))
- fix focal point picker in responsive image settings when installed in a subdirectory ([284993819](https://github.com/marcantondahmen/automad/commit/284993819aa495c350798df9d333e2d83e9c8af4))

## [v2.0.0-beta.57](https://github.com/marcantondahmen/automad/commit/be88dc727a403c6685c0be84a7895124535eda87)

Sat, 12 Sep 2026 17:48:22 +0200

### New Features

- sort saved data objects by key in order to have deterministic output that produces stable diffs on changes ([7e610d166](https://github.com/marcantondahmen/automad/commit/7e610d16665a126cb75a0ee7755b77821320fc20))

### Bugfixes

- always return submitted name or email in password reset code request form ([8256fb835](https://github.com/marcantondahmen/automad/commit/8256fb835dc47fbaa866c9fc1c261cb52bc90895))
- only allow post requests to private api routes ([95fcb7862](https://github.com/marcantondahmen/automad/commit/95fcb786262369e367b67d152dec709d4a2a8e30))

## [v2.0.0-beta.56](https://github.com/marcantondahmen/automad/commit/e1f7850199a997155d03e79817f8145d57c8320a)

Sat, 5 Sep 2026 21:35:01 +0200

### Bugfixes

- fix loading pipe extensions with a non-lowercase base directory path ([26cdec629](https://github.com/marcantondahmen/automad/commit/26cdec6292955f64b3e59b692edcb8850e2d876f))
- fix missing slugs and templates in migrate command ([e76da9fdb](https://github.com/marcantondahmen/automad/commit/e76da9fdbf2186fe1d27779b16c8182956246729))
- fix routes for disabled dashboard ([6c7ac8403](https://github.com/marcantondahmen/automad/commit/6c7ac8403cf1376f81a9ff6453bc9388e3e80e0e))

## [v2.0.0-beta.55](https://github.com/marcantondahmen/automad/commit/73a36f0f0247933ade49c5174d7ee32f62a3b1b0)

Sat, 5 Sep 2026 10:49:36 +0200

### New Features

- keep block handles visible on scroll ([918293b65](https://github.com/marcantondahmen/automad/commit/918293b6534d728f42d0f0dbacd788e19fd3dcda))
- lazy load images in file section ([be1c12a22](https://github.com/marcantondahmen/automad/commit/be1c12a225d70fc7bbfa1df0012ef8cb6b4e8ef6))
- optimize thumbnails in aspect ratio previews ([de2f84830](https://github.com/marcantondahmen/automad/commit/de2f84830c7d00f72892714689118b1436356c22))
- process images with imagick if installed in order to preserve image meta data and only use gd as fallback ([4e4f953c4](https://github.com/marcantondahmen/automad/commit/4e4f953c4df458dc03ac16af2861380fba4cd828))

### Bugfixes

- apply overflow hidden to layout sections that have a defined aspect ratio ([f36844bb6](https://github.com/marcantondahmen/automad/commit/f36844bb6162acf1e62adade32cd13810af9371b))
- fix aspect ratio breakpoints not saving in layout section settings ([a43921aeb](https://github.com/marcantondahmen/automad/commit/a43921aebbc606c17d8c33a2ec48c85a12b4cec4))
- fix edit toggle animation inside in-page editing dock ([79c05a0a5](https://github.com/marcantondahmen/automad/commit/79c05a0a5a1b2a094e93b79f9e08e113c6acb768))
- fix layout section overflow and height in block editor when aspect ratio is defined ([1156c7fc7](https://github.com/marcantondahmen/automad/commit/1156c7fc7218c36180e2d10b986e90838ea1b54a))
- fix minor dashboard color issues ([30fd98b22](https://github.com/marcantondahmen/automad/commit/30fd98b22cda0c187228c7878a1c4f41de817282))
- remove option to resize images using query string parameters in image block ([9ee20e10d](https://github.com/marcantondahmen/automad/commit/9ee20e10d32781a6913f50c1d7fba9b73b6de29a))

## [v2.0.0-beta.54](https://github.com/marcantondahmen/automad/commit/253fece1a8553443c7a196fa8a1838e9ae5a5b9f)

Sun, 16 Aug 2026 17:58:24 +0200

### Bugfixes

- fix toggles in layout section style dialog and refactor the section focal point field ([6fb5e48e2](https://github.com/marcantondahmen/automad/commit/6fb5e48e2c36957b60b7e58e154d848e2c5a5d78))

## [v2.0.0-beta.53](https://github.com/marcantondahmen/automad/commit/5651d20dd27252627ebefb03cf02a8dc691c0f8e)

Sat, 15 Aug 2026 23:07:45 +0200

### Bugfixes

- fix link styles in dashboard ([3ea162f81](https://github.com/marcantondahmen/automad/commit/3ea162f81492a63ef596ca1910645bc02d4229dc))

## [v2.0.0-beta.52](https://github.com/marcantondahmen/automad/commit/f6f910f11ab7d5f53185c8abddaa7004c43f7f28)

Sat, 15 Aug 2026 17:36:14 +0200

### New Features

- add responsive image settings with breakpoints and focal point ([57b081416](https://github.com/marcantondahmen/automad/commit/57b081416ee75607c41407716c6eeab8711416a3))
- add support for caddy and frankenphp web servers ([867053a16](https://github.com/marcantondahmen/automad/commit/867053a16c4a474cb46a113a5bd41659fc8f521f))
- filter saved block data and reduce data file sizes ([3cb40dc56](https://github.com/marcantondahmen/automad/commit/3cb40dc562b0a5ace83a0bc3bdefb686cb175bb0))
- implement background image focal point and responsive aspect ratios for layout sections ([429975a7a](https://github.com/marcantondahmen/automad/commit/429975a7a1315f2f4055b7a97ce20b927e50ad67))
- improve account recovery and setup completion flow ([36ab98922](https://github.com/marcantondahmen/automad/commit/36ab989224e9835ee390fdbee6b71b6eb7fe2c05))
- improve disk usage calculation and quota handling ([0e3c2da63](https://github.com/marcantondahmen/automad/commit/0e3c2da632380e19e0c525709823dd929f4dc8c4))
- support query string parameters in email links ([0e1c759b0](https://github.com/marcantondahmen/automad/commit/0e1c759b01be89886c22e1a1d10a171b8481489e))
- update editorjs ([b2fa009a8](https://github.com/marcantondahmen/automad/commit/b2fa009a8966e3e594809efd5a13d4e0c20d08c0))
- update prism themes ([2a10556ec](https://github.com/marcantondahmen/automad/commit/2a10556ec2ce4dd0f2ddfb60f459309bab5bf990))
- update standard lite theme ([aeb4c61b5](https://github.com/marcantondahmen/automad/commit/aeb4c61b58c4027b6428ff54b9051eb4c7385ead))

### Bugfixes

- fix automad language syntax highlighting grammar ([25357f304](https://github.com/marcantondahmen/automad/commit/25357f304f9a4d458a278e6e5f177303bf280d96))
- fix modal field buttons ([6d7974296](https://github.com/marcantondahmen/automad/commit/6d7974296bbbac99fc55226b7a031267a96edc13))
- remove resize feature from image picker ([7d90332f2](https://github.com/marcantondahmen/automad/commit/7d90332f2a68359bca031e959e9d191ac8846290))
- replace &nbsp; with normal whitespace and fix hyperlink arrows in blocks ([991ba785d](https://github.com/marcantondahmen/automad/commit/991ba785dbaa2aa771bdec559a3649833ec2e9a1))

## [v2.0.0-beta.51](https://github.com/marcantondahmen/automad/commit/fe6d332b9eae41c86e7fad228b2a07ca935b31ce)

Sun, 19 Jul 2026 15:55:09 +0200

### Bugfixes

- fix search and replace in shared data ([ce9789472](https://github.com/marcantondahmen/automad/commit/ce97894725bf17a46586f45e2f1f9b1e43198057))

## [v2.0.0-beta.50](https://github.com/marcantondahmen/automad/commit/3e88122efeb22c8147912f8457ba61ee1e45afb6)

Sun, 19 Jul 2026 14:57:18 +0200

### Bugfixes

- fix search and replace with html special characters ([395d62584](https://github.com/marcantondahmen/automad/commit/395d62584987b5fb149a9b322b8206b708f57818))

## [v2.0.0-beta.49](https://github.com/marcantondahmen/automad/commit/c1c0bbe84dbca1ee70db59d5b89967d0193da1b1)

Sat, 18 Jul 2026 17:45:06 +0200

### New Features

- update standard lite theme ([ef38ad1d6](https://github.com/marcantondahmen/automad/commit/ef38ad1d6590d0a9208812981bb907f9074f1257))

### Bugfixes

- fix automad prism grammar ([8db618a29](https://github.com/marcantondahmen/automad/commit/8db618a298340d4ebf65761d15023bd1c35db94a))
- fix focus of ai assistance prompt when opening it ([bfd4391c7](https://github.com/marcantondahmen/automad/commit/bfd4391c7121a781a7d176517b584429bfbf3856))

## [v2.0.0-beta.48](https://github.com/marcantondahmen/automad/commit/0a2e57f010fad719dda4781a92323e0624d80f5f)

Thu, 16 Jul 2026 19:40:21 +0200

### New Features

- add option to set a custom title that is displayed on open-graph images ([73e8fb6e4](https://github.com/marcantondahmen/automad/commit/73e8fb6e4578ad7b8b16990019dd6226f8c17ed8))
- update image slideshow and gallery block ui ([37ee8da29](https://github.com/marcantondahmen/automad/commit/37ee8da29a2c0290f7c739f6b8d16761900fb24b))
- update standard lite theme ([f542c9827](https://github.com/marcantondahmen/automad/commit/f542c98275e53da3b46e9f9c482228cd042ff10f))
- wait for confirmation before discarding unsaved changes in the in-page editing dialog ([6c574cfb4](https://github.com/marcantondahmen/automad/commit/6c574cfb45a9fb067e883a36086c6a593b074575))

### Bugfixes

- exclude aliases from sitemap.xml ([0807eaf07](https://github.com/marcantondahmen/automad/commit/0807eaf07f136214a27c1532107e65fefc73f8d4))
- fix syntax highlighting of foreach keyword in automad language ([b18246a5e](https://github.com/marcantondahmen/automad/commit/b18246a5ec38eda64f44ab6d61b70f4a22dd13ab))

## [v2.0.0-beta.47](https://github.com/marcantondahmen/automad/commit/9b22f9a7cc1df09a3f882334244145f9206fc6ad)

Sun, 12 Jul 2026 12:00:13 +0200

### New Features

- show latest commit details of private repository packages ([e6b241fe0](https://github.com/marcantondahmen/automad/commit/e6b241fe094238471765e8fd7194a103597e24e3))
- show relative dates ([bc3098994](https://github.com/marcantondahmen/automad/commit/bc30989944d92c752b8ac7b213ccdcfa0478bf7a))
- update standard lite theme ([925f40e94](https://github.com/marcantondahmen/automad/commit/925f40e948a5efe6df38e1fc5b0b5bbd62afe27e))

### Bugfixes

- fix change event not being fired when clearing date field ([58213b762](https://github.com/marcantondahmen/automad/commit/58213b7625f99762767967077ee78b6ce7bab9b7))

## [v2.0.0-beta.46](https://github.com/marcantondahmen/automad/commit/d5ed72c6e462b39125b828f865b8cc235a415e7b)

Mon, 6 Jul 2026 20:05:06 +0200

### New Features

- show notification if a package was not updated due to version constraints ([3fb922077](https://github.com/marcantondahmen/automad/commit/3fb922077d3d2284f6354cb1b4f38d3b7e3b3e9a))
- update standard lite theme ([47e69ac26](https://github.com/marcantondahmen/automad/commit/47e69ac2639a2adb48548f78cdbe0acfa152551a))

## [v2.0.0-beta.45](https://github.com/marcantondahmen/automad/commit/327cb9772549a6b088277ad41746c90c7b9b60fb)

Sun, 5 Jul 2026 17:15:23 +0200

### New Features

- update standard lite theme to version 0.2.0 ([b2c28bbe3](https://github.com/marcantondahmen/automad/commit/b2c28bbe32258abf10b49cab6f8de58bf2417d0a))

## [v2.0.0-beta.44](https://github.com/marcantondahmen/automad/commit/f8b63dc9b17efb09f2f3f2c6e6db3e3f80ff6aaf)

Sat, 20 Jun 2026 11:48:40 +0200

### New Features

- update standard lite theme ([9a863a771](https://github.com/marcantondahmen/automad/commit/9a863a77134c2959683d62804c238118a4ea3652))

### Bugfixes

- clear cache when changing ai provider settings in order to display changes correctly ([03f0fc3df](https://github.com/marcantondahmen/automad/commit/03f0fc3df1b69bd80e8606b117eec7063492dfa9))
- fix height calculation of auto-sized textareas ([a4f8c7511](https://github.com/marcantondahmen/automad/commit/a4f8c7511f806632efbcbea4fe2c4701501fae16))
- fix selecting a tag from dropdown when using the enter key ([319ba32d1](https://github.com/marcantondahmen/automad/commit/319ba32d1d6aeb3c88eff44cdabd5b70e3fddd72))
- fix warning when unserializing ai provider configs ([b5fb2751b](https://github.com/marcantondahmen/automad/commit/b5fb2751b55b884bbfde9363ef5efd880b1466d5))
- remove markdown code blocks from ai assistance output ([f7904fed1](https://github.com/marcantondahmen/automad/commit/f7904fed178e6062bbb8b53be7dac54c05aa4136))

## [v2.0.0-beta.43](https://github.com/marcantondahmen/automad/commit/f652576a419b0b2993815e480228f74a1da6f510)

Sun, 14 Jun 2026 20:39:14 +0200

### Bugfixes

- fix filtering of missing images in galleries and slideshows ([5814fd5fd](https://github.com/marcantondahmen/automad/commit/5814fd5fd37c8260b4edbab1cda460f6ae3fa07b))

## [v2.0.0-beta.42](https://github.com/marcantondahmen/automad/commit/4862c34453c3aed2c37f784653167a476b150b61)

Sun, 14 Jun 2026 19:35:18 +0200

### Bugfixes

- fix image picker for single images ([b42306533](https://github.com/marcantondahmen/automad/commit/b4230653331b1da4a192600c1be240432625f91b))

## [v2.0.0-beta.41](https://github.com/marcantondahmen/automad/commit/7b9755bfd3bc30f54b7bbdbe2ee692656635b834)

Sun, 14 Jun 2026 17:45:32 +0200

### New Features

- improve ai assistance user experience ([55e1b8039](https://github.com/marcantondahmen/automad/commit/55e1b80391506d8530d24c53170c14db48e6cdf9))

### Bugfixes

- scope text selection of ai assisted writing to the containing editor ([8ebf34098](https://github.com/marcantondahmen/automad/commit/8ebf3409892cd37b2068cef208b3dec82928d7dc))

## [v2.0.0-beta.40](https://github.com/marcantondahmen/automad/commit/1e0f2a121083a0a9b8c2a01c6957a9d4818f3b05)

Sat, 13 Jun 2026 12:44:31 +0200

### New Features

- add option to define custom system instructions for ai providers ([ae514d747](https://github.com/marcantondahmen/automad/commit/ae514d747fe41277436e15b63f555cd8a3097c8a))
- allow selection of multiple images at once in gallery and slideshow blocks ([d2355354a](https://github.com/marcantondahmen/automad/commit/d2355354abf4eb8339914b5d964cb799207d3c75))
- improve ui view transitions ([2d7866c62](https://github.com/marcantondahmen/automad/commit/2d7866c629431e371c6aa18ce72c27b49cd5c219))

### Bugfixes

- filter galleries and slideshows to only include existing files ([40eb219ba](https://github.com/marcantondahmen/automad/commit/40eb219bacfbb258afdd74b56a81c272841dca90))
- fix unnecessary api key and model validation requests in ai provider settings ([1ae46eecb](https://github.com/marcantondahmen/automad/commit/1ae46eecbb7b16fc9818761f69a539e303ff7cc9))

## [v2.0.0-beta.39](https://github.com/marcantondahmen/automad/commit/daf345883289094725d073adbc24e7f1d6cf5fad)

Sat, 6 Jun 2026 22:50:31 +0200

### Bugfixes

- fix dashboard heading spacing ([010aa631c](https://github.com/marcantondahmen/automad/commit/010aa631cdd13a7f3a10d5057a9577ec4d03f727))

## [v2.0.0-beta.38](https://github.com/marcantondahmen/automad/commit/d62aae21b0328a700df54342311fb86c6e5f149a)

Sat, 6 Jun 2026 22:07:17 +0200

### New Features

- add setup wizard for new installations and after system updates ([9be052c4c](https://github.com/marcantondahmen/automad/commit/9be052c4ca7697a42725b22ffdb366d2aa639bff))
- include + into regex for valid email addresses ([fafec3c71](https://github.com/marcantondahmen/automad/commit/fafec3c718c01f9d64d00a20e4747fbb19b600fc))
- update standard-lite theme ([6fea03e6f](https://github.com/marcantondahmen/automad/commit/6fea03e6f009b332a65f620bf727ae25db8576b6))

## [v2.0.0-beta.37](https://github.com/marcantondahmen/automad/commit/c24eb96ee1c9743d568e33a376dea2263af5c22a)

Tue, 2 Jun 2026 22:01:05 +0200

### Bugfixes

- fix selection preview binding issue in ai assistance ui ([8c19c19fe](https://github.com/marcantondahmen/automad/commit/8c19c19fedd220cea58d9a1f98f7d51a84a988bc))

## [v2.0.0-beta.36](https://github.com/marcantondahmen/automad/commit/c3eda0bba772aefc98f6296227b225326944721d)

Tue, 2 Jun 2026 21:35:02 +0200

### New Features

- show count of selected blocks in ai assistance prompt ui ([180984108](https://github.com/marcantondahmen/automad/commit/180984108f21b71c57a39acbbcaf4e96f065d464))

## [v2.0.0-beta.35](https://github.com/marcantondahmen/automad/commit/c59a7aebda4f74e28fa54087aea1f9481fedd65a)

Tue, 2 Jun 2026 20:50:37 +0200

### Bugfixes

- fix display for selected content in ai assistance prompt ui ([128080622](https://github.com/marcantondahmen/automad/commit/128080622c2868d108ca6c472adf282dfa0f1d3e))
- fix z-index of ai assistance ui ([c89c1eff7](https://github.com/marcantondahmen/automad/commit/c89c1eff7308b588cb18c49bfe5c828c5e049f36))

## [v2.0.0-beta.34](https://github.com/marcantondahmen/automad/commit/ac9347de71cc694f1cfd6de6666c4b5e2ca6c0e8)

Tue, 2 Jun 2026 20:04:57 +0200

### New Features

- integrate ai-assistance for writing into block editor ([267f3bc0a](https://github.com/marcantondahmen/automad/commit/267f3bc0a0ca84d75d0e21e12ea2a4588cdbdce1))
- update editorjs package ([73ff9ac14](https://github.com/marcantondahmen/automad/commit/73ff9ac14deb9186db2e61d22eb7b89020659ebd))

### Bugfixes

- fix missing inline styles in collapsible section content ([10d8d40f8](https://github.com/marcantondahmen/automad/commit/10d8d40f8b00b24d41ac1650707145369c56f75c))

## [v2.0.0-beta.33](https://github.com/marcantondahmen/automad/commit/e6c8e1b3bb20c2f1540b0b9451238f4f560c49af)

Fri, 22 May 2026 21:49:50 +0200

### New Features

- also return success on account recovery token requests when user doesn't exist ([eac0b05da](https://github.com/marcantondahmen/automad/commit/eac0b05dafdb0ddf8b9139dad8929aaba86568ca))
- improve editing performance by caching disk usage information ([d1238cc15](https://github.com/marcantondahmen/automad/commit/d1238cc15e8f6716bddb72a53aa970b9c60cc218))

## [v2.0.0-beta.32](https://github.com/marcantondahmen/automad/commit/d9dc838ab916ae566f6726409ccb2bb20b529c48)

Mon, 11 May 2026 11:44:31 +0200

### Bugfixes

- fix dashboard navigation being locked when api request has failed due to bad connection ([a78951362](https://github.com/marcantondahmen/automad/commit/a789513622579b9183d61e0020e97d296c778a55))

## [v2.0.0-beta.31](https://github.com/marcantondahmen/automad/commit/c7bbdb71cd2b384dd258035392869077ff9b4f55)

Sun, 10 May 2026 12:32:26 +0200

### New Features

- add option to disable in-page edit mode in page previews ([644c5aeab](https://github.com/marcantondahmen/automad/commit/644c5aeabfc56952f0a00c491453cbaae1f3a4c3))

### Bugfixes

- fix email template styling ([99736f93b](https://github.com/marcantondahmen/automad/commit/99736f93be5883ef8a788e27f4efc92167e438ad))

## [v2.0.0-beta.30](https://github.com/marcantondahmen/automad/commit/49b7361b10dcfe671798b826933bcb8c76a7c6fd)

Fri, 8 May 2026 12:29:17 +0200

### Bugfixes

- fix email styles on ios mail client ([050079831](https://github.com/marcantondahmen/automad/commit/0500798311d1448db8029a06cf1a24cc5f7360b8))

## [v2.0.0-beta.29](https://github.com/marcantondahmen/automad/commit/1314f6baa01832e58ca5f424e03311565f8fe43d)

Fri, 8 May 2026 04:40:29 +0200

### New Features

- create cache directory if needed ([c5b673cbb](https://github.com/marcantondahmen/automad/commit/c5b673cbb3df64988068ff8d34c51bf007e20a83))
- improve invitation and account recovery flow ([3e12340f0](https://github.com/marcantondahmen/automad/commit/3e12340f00c7b7bf125e64dbd9bdc640d005e654))
- improve user invitation flow ([c32aa631b](https://github.com/marcantondahmen/automad/commit/c32aa631b6e3e46bb591adb5599bfd61a2d87d25))
- update design of configuration test emails ([777931209](https://github.com/marcantondahmen/automad/commit/7779312090ac8cad26368979d762915b2666a6b0))
- update design of email templates ([52f316e13](https://github.com/marcantondahmen/automad/commit/52f316e130563dfbeca4f87eb933611079e53264))

### Bugfixes

- fix formatting of multiline messages that are sent via mail forms ([0d555e5ee](https://github.com/marcantondahmen/automad/commit/0d555e5eea852b88240f5148aaecebc6a4916d99))
- properly encode mailer dsn components ([4fb08ad55](https://github.com/marcantondahmen/automad/commit/4fb08ad55dd69865110b75b7db531bd4300492d1))

## [v2.0.0-beta.28](https://github.com/marcantondahmen/automad/commit/a8d385b6fe4a97ae6014d7651b063df6cee7f126)

Thu, 30 Apr 2026 10:30:28 +0200

### Bugfixes

- fix public access to the user-collection/create-first-user api route after the first user has been created ([4ff284fe9](https://github.com/marcantondahmen/automad/commit/4ff284fe9dd5e38c014dfba0018bac5eac0e91d1))

## [v2.0.0-beta.27](https://github.com/marcantondahmen/automad/commit/6e97e9d6a8e33380428ceed04b61bcb8109d6464)

Sun, 12 Apr 2026 20:41:57 +0200

### New Features

- add optional two factor authentication with totp ([64b1892f1](https://github.com/marcantondahmen/automad/commit/64b1892f1787c0bf5ae4ecf26bdbf3aeb5d18e7d))
- implement rate limiting for failed sign-in attempts ([fea5667a2](https://github.com/marcantondahmen/automad/commit/fea5667a2100000a04bca19fcf8b502800092ac1))
- improve account recovery flow and account settings ui ([a3bd987e6](https://github.com/marcantondahmen/automad/commit/a3bd987e69b8ba8cc14ff2d5e49a8540d4820311))

### Bugfixes

- fix empty forms when closing a modal dialog on same page ([e54cd3785](https://github.com/marcantondahmen/automad/commit/e54cd37852d0119f11f87339aaf431ea4b15b486))

## [v2.0.0-beta.26](https://github.com/marcantondahmen/automad/commit/cc81a0588c2ae9e7d445796320ac174fc82f8ca5)

Mon, 6 Apr 2026 13:44:34 +0200

### New Features

- improve theme and template selection ui ([dccbe252d](https://github.com/marcantondahmen/automad/commit/dccbe252d1f308e58bb7b3c091c933f8aa7857b9))
- run extensions check on start ([f1142828d](https://github.com/marcantondahmen/automad/commit/f1142828d3ccf0bb1a991ba058c992c9d6515695))
- show theme path in theme and template select fields ([0eabcb1c6](https://github.com/marcantondahmen/automad/commit/0eabcb1c6c6b2369d0f8b04b77fcf3a46f825d04))

### Bugfixes

- fix debug settings ui ([6a6617727](https://github.com/marcantondahmen/automad/commit/6a66177276d2aab51f182f518e88b63b006c4cbe))

## [v2.0.0-beta.25](https://github.com/marcantondahmen/automad/commit/9d3049175d056b32c79e97cd3a75d11aed7e2ca5)

Fri, 3 Apr 2026 22:41:40 +0200

### Bugfixes

- fix empty list of page images inside image picker dialogs ([ef05b7ca3](https://github.com/marcantondahmen/automad/commit/ef05b7ca3be87e79b76e6523232ce808b5a421f8))

## [v2.0.0-beta.24](https://github.com/marcantondahmen/automad/commit/dc09e8b9badd4b1086a787e12d040b98999b56bc)

Fri, 3 Apr 2026 11:04:45 +0200

### New Features

- prevent stacking of pending requests to the same controller in the dashboard ([6886ff4ef](https://github.com/marcantondahmen/automad/commit/6886ff4ef2c0959de37f419b1967d82f5a9658a4))

## [v2.0.0-beta.23](https://github.com/marcantondahmen/automad/commit/e00c3a58b963eb1a47847f0f5c6112f92cbfe9f3)

Mon, 30 Mar 2026 19:31:46 +0200

### Bugfixes

- fix auto saving in component editor ([b7cdcf207](https://github.com/marcantondahmen/automad/commit/b7cdcf207889ff6d59155a9a7403f043d2dd8477))
- fix focus of first block when clicking outside of editor in in-page edit mode ([8db8f9b3e](https://github.com/marcantondahmen/automad/commit/8db8f9b3ed5b11ac69285334ef1aee718415baa2))
- fix jumping scroll positions on drag and drop events and during undo and redo mutations ([e55d9f6b0](https://github.com/marcantondahmen/automad/commit/e55d9f6b05ed094505519ffb09212aad41789a7c))
- make buttons block wrap ([a52afbbca](https://github.com/marcantondahmen/automad/commit/a52afbbca334142a8c57eb829f027fb0b8189455))

## [v2.0.0-beta.22](https://github.com/marcantondahmen/automad/commit/1d1e79433a6a97a19236f1a69892b58a85fee8ce)

Sat, 28 Mar 2026 20:41:32 +0100

### New Features

- add support for .env files in local development setups ([fae41956c](https://github.com/marcantondahmen/automad/commit/fae41956c598e8312328375aaf2876bf3f50272e))

### Bugfixes

- fix edit locks when working on a page using the dashboard and in-page editing at the same time ([307846e36](https://github.com/marcantondahmen/automad/commit/307846e3664cccc098d51ef02830155c536e5e50))

## [v2.0.0-beta.21](https://github.com/marcantondahmen/automad/commit/28cc50da9e26480023960c836dcdd5886b583c89)

Sun, 22 Mar 2026 18:21:31 +0100

### Bugfixes

- prevent accidential dropping components onto an editor instance as block inside the component editor ([c0ce3c1e4](https://github.com/marcantondahmen/automad/commit/c0ce3c1e46cd03e913ebb0c833c12c64b312df75))

## [v2.0.0-beta.20](https://github.com/marcantondahmen/automad/commit/4661dd0340b7da67c39008dbdf08864a3951908d)

Sun, 22 Mar 2026 18:11:24 +0100

### New Features

- implement a more stable controller locking for selected routes in order to prevent overwriting changes when working on the same data in different browser tabs ([d5e063362](https://github.com/marcantondahmen/automad/commit/d5e0633624e046cd34d96c4d50d8fbbc5a46f47d))
- show reload confirmation dialog instead of error notification when a page is locked by another instance ([b4212a431](https://github.com/marcantondahmen/automad/commit/b4212a43145202f121ef9f03f5d367f41a9a4c32))

### Bugfixes

- fix component editor issues when sorting components ([f5d7f9cca](https://github.com/marcantondahmen/automad/commit/f5d7f9ccad355e95a322146e0c4a3aa62dea9998))
- fix height of nested blocks with a default width in a vertically stretched layout ([6381ab2dd](https://github.com/marcantondahmen/automad/commit/6381ab2dd60bba163c51f6781caa1b428962c64f))
- fix restoring filters and scroll position on window reloads ([8e3b09111](https://github.com/marcantondahmen/automad/commit/8e3b09111cdeadf3304095165a709bc071c29caf))
- fix saving data twice on first change after page load ([a47ff84d5](https://github.com/marcantondahmen/automad/commit/a47ff84d532db5a58563d310e919840570a18f8c))
- reset border styles for nested layout sections in editor ([d234da75e](https://github.com/marcantondahmen/automad/commit/d234da75eeffafb34d765c086620873835c45785))

## [v2.0.0-beta.19](https://github.com/marcantondahmen/automad/commit/59e7ffea3a0a439bdc1eb7cd1c14d44e3f3cf906)

Sun, 15 Mar 2026 17:03:27 +0100

### Bugfixes

- fix attribute tunes rendering ([e4c471807](https://github.com/marcantondahmen/automad/commit/e4c471807c6fa1624648a1214d41757272444ba1))
- fix errors during block rendering for layout sections and nested lists ([c2c0628ca](https://github.com/marcantondahmen/automad/commit/c2c0628ca438b94371c62f64c7def1573beb2547))
- fix rendering of nested layout sections with class or id attributes in block editor ([6f1ac09ff](https://github.com/marcantondahmen/automad/commit/6f1ac09ff7fe73837577e430f8255132ebcdf3fc))
- update sample content ([7debe6ee7](https://github.com/marcantondahmen/automad/commit/7debe6ee772e77fa0a7d931aca3814eddced0b47))

## [v2.0.0-beta.18](https://github.com/marcantondahmen/automad/commit/4a16d8c3a7d38dc6e17e8010029cda59497c6ad8)

Thu, 12 Mar 2026 19:40:41 +0100

### New Features

- add opening and closing transitions to component editors ([23f95499f](https://github.com/marcantondahmen/automad/commit/23f95499f9be124db08a81f13c0686feb28ac7a8))
- update quick start guide ([ddf5efe93](https://github.com/marcantondahmen/automad/commit/ddf5efe93c8b7a19121ba2709e692e285cb9bfa3))

### Bugfixes

- show all tags including those of hidden pages in the pagelist block ui ([035aa9aa5](https://github.com/marcantondahmen/automad/commit/035aa9aa51d145ce116121544ca81ae3d16ea52a))

## [v2.0.0-beta.17](https://github.com/marcantondahmen/automad/commit/8ddfa88f792aeabc65132f8163764d9ad65506af)

Sun, 8 Mar 2026 20:30:58 +0100

### New Features

- update standard lite theme ([4b87b4a6a](https://github.com/marcantondahmen/automad/commit/4b87b4a6a6a4bdaae2511c04f05f2f5325fe18a1))
- **ui**: make component block collapsible in editor ([93bd3bde9](https://github.com/marcantondahmen/automad/commit/93bd3bde934420369f63a45e9682f7531f26bf2b))

### Bugfixes

- don't focus blocks in collapsible sections on load ([90043c12d](https://github.com/marcantondahmen/automad/commit/90043c12dc844eae2048afa84422ca2579b188ad))
- fix horizontal scrolling of sidebar on touch devices ([73db6c6c1](https://github.com/marcantondahmen/automad/commit/73db6c6c1ae5bf82e4e7ee688a5fea6b7740dba0))
- fix redundant saving of block data on first render ([9fa3d9fd7](https://github.com/marcantondahmen/automad/commit/9fa3d9fd7a5db4c2fd48661b80de31e31b578504))
- fix render issues when blocks are being moved using the tunes dropdown ([22dc8b12c](https://github.com/marcantondahmen/automad/commit/22dc8b12cfe1d1b2aa1c1e77b20683828e497323))
- fix text overflow in class and id badges ([d9e932c52](https://github.com/marcantondahmen/automad/commit/d9e932c52c0b7c042008bb1dc5f3d48276bc9472))
- make publish requests wait for other api requests in order to prevent publishing during auto saving ([e88124273](https://github.com/marcantondahmen/automad/commit/e8812427302049e261a9030da2fbcdb68655d0eb))

## [v2.0.0-beta.16](https://github.com/marcantondahmen/automad/commit/8149c137a70177a92a57125a53ad8964fc8691b4)

Wed, 18 Feb 2026 11:32:51 +0100

### New Features

- add official support for php's built-in web server ([f9f7c6b8b](https://github.com/marcantondahmen/automad/commit/f9f7c6b8b6305707113c52da60294562b86e739a))
- change license from mit to o'saasy ([8b99b447e](https://github.com/marcantondahmen/automad/commit/8b99b447e6fdccdeb6633a456e472196683c3e6f))
- filter out empty layout section styles in order to reduce data file size ([eab5e270f](https://github.com/marcantondahmen/automad/commit/eab5e270f0fe13f84569be87022b190588dcdcd2))
- implement search index caching ([37d71e9e1](https://github.com/marcantondahmen/automad/commit/37d71e9e15136ef7a1c7e122ce8b1292abb488cc))
- improve content search ([5170315bc](https://github.com/marcantondahmen/automad/commit/5170315bce0791e5ae99e21c2b6c9beed3355fae))
- improve replacement inside block data ([e17b6599a](https://github.com/marcantondahmen/automad/commit/e17b6599a1c26f2c59710b9ed93f0ea1413345df))
- update prism themes ([894ef189e](https://github.com/marcantondahmen/automad/commit/894ef189ecf162f2e0c8d908f14edef9e4e9c931))

### Bugfixes

- fix code block margins ([329a92b43](https://github.com/marcantondahmen/automad/commit/329a92b434d7950f065feab72727a6021c5a3760))

## [v2.0.0-beta.15](https://github.com/marcantondahmen/automad/commit/25743a400d0a820fd70bc8d38cd7e86b6939ae71)

Sun, 1 Feb 2026 16:55:13 +0100

### New Features

- implement page transitions for dashboard pages ([ddcd541f1](https://github.com/marcantondahmen/automad/commit/ddcd541f10002f902ec5575bd41f18621090136a))

### Bugfixes

- fix custom foreground colors in layout section blocks inside block editor ([47e4b0310](https://github.com/marcantondahmen/automad/commit/47e4b0310627ff0e4b8d5012505355be5aaa3f9d))
- fix layout shift when changing to a page route inside the dashboard ([676056dc0](https://github.com/marcantondahmen/automad/commit/676056dc0347b2c3ae29d5e7fdd6c82af520756a))
- fix progress bar showing up on background api requests ([1c7fade4e](https://github.com/marcantondahmen/automad/commit/1c7fade4e101f3a236e9af3db0adcb867f982027))

## [v2.0.0-beta.14](https://github.com/marcantondahmen/automad/commit/493a2bd1cc9e236cd902c141aab3e3fb0be7ee21)

Sun, 25 Jan 2026 19:21:04 +0100

### Bugfixes

- editor borders inside layout sections ([daa825178](https://github.com/marcantondahmen/automad/commit/daa8251781e531d094722bf52c737efb1fd6122d))
- fix hidden layout toolbars of a nested layout sections inside cards with overflow hidden ([4d9d80feb](https://github.com/marcantondahmen/automad/commit/4d9d80feb3452d83f72cde531404c5da52140402))

## [v2.0.0-beta.13](https://github.com/marcantondahmen/automad/commit/ef4a886501daba127911efb77888e0b28d888be9)

Fri, 23 Jan 2026 21:32:48 +0100

### New Features

- update standard lite theme ([8d8eb7067](https://github.com/marcantondahmen/automad/commit/8d8eb70671f9b81e2911f610e29904566be905fe))

### Bugfixes

- fix rendering of layout section content that is optimized for cards ([244a881ec](https://github.com/marcantondahmen/automad/commit/244a881ecbd62fc4b88fe13f9369775a8bef8703))

## [v2.0.0-beta.12](https://github.com/marcantondahmen/automad/commit/21acc639b0e2c31b6706141af10564d47699ca16)

Wed, 21 Jan 2026 23:04:31 +0100

### New Features

- update standard lite theme ([c61564b33](https://github.com/marcantondahmen/automad/commit/c61564b33e12dfa6b2a048fec89ed9c1a56544ad))

### Bugfixes

- spacing between elements with automatic width inside layout sections ([aa52563d6](https://github.com/marcantondahmen/automad/commit/aa52563d6b57dac42ae10baba345e2c6c8e6c8e0))

## [v2.0.0-beta.11](https://github.com/marcantondahmen/automad/commit/d19e2e0613bafe62eb41f13b1894116aecd2f2fa)

Sun, 18 Jan 2026 17:25:20 +0100

### Bugfixes

- fix code editor styles ([7fec19884](https://github.com/marcantondahmen/automad/commit/7fec19884bb665f5313878a5f7de6ad648a476a6))

## [v2.0.0-beta.10](https://github.com/marcantondahmen/automad/commit/26fe7a7614af1007056652e062cddd527f154466)

Sun, 18 Jan 2026 11:41:41 +0100

### New Features

- add debugging indicator to pages when debug mode is enabled ([a3ba622e8](https://github.com/marcantondahmen/automad/commit/a3ba622e849b9efde0066d7ece57a88ba9eb9844))
- add result count on file basis to search ([7208905b5](https://github.com/marcantondahmen/automad/commit/7208905b59a8891106b2f5bceed0b7f11945786f))
- always log warnings and notices ([5b0e9b5d1](https://github.com/marcantondahmen/automad/commit/5b0e9b5d1819d06d622c35514a231b27e319c1b5))
- cache outdated packages when searching for package updates ([11cfecf32](https://github.com/marcantondahmen/automad/commit/11cfecf32ad452c529f83893f924f48626e03a2c))
- improve debugging and logging to files ([f941108fe](https://github.com/marcantondahmen/automad/commit/f941108fe513fa8f09a1c2cee2974de4d4f84ea7))
- improve debugging config ui ([428051cd2](https://github.com/marcantondahmen/automad/commit/428051cd25ddab24ce2bd6f9d89f454f3a0ccd08))
- reduce logging in dashboard forms ([d1f7bdf8b](https://github.com/marcantondahmen/automad/commit/d1f7bdf8b70b419d5458c84ecc48f3fe6ba9643c))
- reduce logging in debug mode ([3716148b4](https://github.com/marcantondahmen/automad/commit/3716148b40b406891f93a5efe727b36923336031))
- remove curl_close calls in order to be php 8.5 compatible ([e9deed671](https://github.com/marcantondahmen/automad/commit/e9deed671e8d4b12f80667125a531f94cf23fc61))
- replace copy button text with icons in code blocks ([6f949ae91](https://github.com/marcantondahmen/automad/commit/6f949ae91e7c7b668746bb93ddf9b35e1bc38175))
- show warning in the browser console if debugging is only enabled using log files ([877c03135](https://github.com/marcantondahmen/automad/commit/877c03135368efecd4c07fe75a9bd8f1b1af164f))
- update cocur/slugify to version 4.7.1 ([c88d888bd](https://github.com/marcantondahmen/automad/commit/c88d888bd546490a479c19c28a3a3b937d474df3))
- update composer to version 2.9.3 ([ae8a82c1d](https://github.com/marcantondahmen/automad/commit/ae8a82c1d3078f88380b1add6f2174ec4ffcaa65))
- update console commands for debug log handling ([96fab3d67](https://github.com/marcantondahmen/automad/commit/96fab3d67b75be5843f8e6740355ca02739eef36))
- update standard lite theme ([3a66fb9f4](https://github.com/marcantondahmen/automad/commit/3a66fb9f462c65368fafe40197cefe3db9675052))

### Bugfixes

- fix debug log forwarding from api requests to browser console ([cffa1a051](https://github.com/marcantondahmen/automad/commit/cffa1a051434bd46f35b280b9a0b4fb626d9558d))
- fix table block layout ([4334e901d](https://github.com/marcantondahmen/automad/commit/4334e901de1d4818ef1cc93920c6f7b1993fbd29))
- fix text align tooltips ([447db5361](https://github.com/marcantondahmen/automad/commit/447db5361319e86e9415de54778a4ceb27a06566))
- fix unused data fields handling ([ae97e0629](https://github.com/marcantondahmen/automad/commit/ae97e06297ca9d630712f1a27c8b2c92cab4be40))
- fix warnings when creating image instance with invalid file path ([55b262cab](https://github.com/marcantondahmen/automad/commit/55b262cab242993146508e918333273b53962e41))

## [v2.0.0-beta.9](https://github.com/marcantondahmen/automad/commit/18b53698a6a2ce19a094cbeab38682efeb2f99b7)

Mon, 5 Jan 2026 21:35:17 +0100

### Bugfixes

- fix gallery lightbox issues on mobile devices ([ac1cc83e6](https://github.com/marcantondahmen/automad/commit/ac1cc83e6982d1022a05435c5016dd07311bff88))

## [v2.0.0-beta.8](https://github.com/marcantondahmen/automad/commit/9a3effdbf9cee42901cc89541e4c8de7caeaeebe)

Mon, 5 Jan 2026 20:10:55 +0100

### New Features

- add option to sign out all users ([5432b6ddd](https://github.com/marcantondahmen/automad/commit/5432b6ddd610567dc1d2a8e5fdd691815c7d33f7))
- sort tags ([8fb6724bc](https://github.com/marcantondahmen/automad/commit/8fb6724bc17aa9e7c11a3ecbff14356b974e95cd))

### Bugfixes

- clear import form when closing modal ([092ef15f3](https://github.com/marcantondahmen/automad/commit/092ef15f3f2e6ea6a2855eab0e89a0c9ef768c68))
- clear user forms when modal closes ([75d8cbc13](https://github.com/marcantondahmen/automad/commit/75d8cbc134e2b6816cccb9548f625cf32a2a6cdd))
- fix select field rendering after switching to incompatible themes ([e3ca0dfe2](https://github.com/marcantondahmen/automad/commit/e3ca0dfe21e3eed80758b8f21725ecc8797bb822))
- improve gallery rendering stability ([e5cce8660](https://github.com/marcantondahmen/automad/commit/e5cce86608d92ed8e613ea016348f976ec049d66))

## [v2.0.0-beta.7](https://github.com/marcantondahmen/automad/commit/d28ad2dee88d8c5555eb55409c555d843727efa3)

Fri, 2 Jan 2026 22:15:33 +0100

### New Features

- add remove button for unused content ([44a23f587](https://github.com/marcantondahmen/automad/commit/44a23f587662f9b50a5d259f0654a40ed439f776))
- keep incompatible content when switching themes or templates ([e87f7fdcc](https://github.com/marcantondahmen/automad/commit/e87f7fdccc95341cd6afe25c334f94d08a046129))
- update standard lite theme ([2283e6bdc](https://github.com/marcantondahmen/automad/commit/2283e6bdc767f8cc89c5e4bd02109bb6a2c0cdae))

### Bugfixes

- fix content filtering ([8c40279a6](https://github.com/marcantondahmen/automad/commit/8c40279a6a62eea7ba83e0c48093821b5dcacdb2))

## [v2.0.0-beta.6](https://github.com/marcantondahmen/automad/commit/22522dbadd8b4eed189ce7645cd8da46097148ac)

Thu, 1 Jan 2026 15:32:23 +0100

### New Features

- add official support for litespeed servers ([579401411](https://github.com/marcantondahmen/automad/commit/5794014119ba6f136969ee2c43cb46a91b5bda9b))
- add svg favicon for dashboard ([fe4d6f33e](https://github.com/marcantondahmen/automad/commit/fe4d6f33e2a901a0ee8ece6ba25befc8734596ef))
- update quick start guide ([17a89768c](https://github.com/marcantondahmen/automad/commit/17a89768c311852970dba890539f8e99c3cbcf15))
- update standard lite theme ([4dcc4074c](https://github.com/marcantondahmen/automad/commit/4dcc4074c58da9b9d57de16be04151e8ed8ae957))

### Bugfixes

- fix default image slideshow speed ([a8bec8cb2](https://github.com/marcantondahmen/automad/commit/a8bec8cb2eba3abd612127194b9de9182cee3f8f))
- fix overlapping layout sections when using id or class tunes ([84dbcda5b](https://github.com/marcantondahmen/automad/commit/84dbcda5bfd0048c7e338c32223e2f23656fa7b2))
- fix z-index issues when using the inline toolbar in a block that is followed by a component ([8ee8ea1fd](https://github.com/marcantondahmen/automad/commit/8ee8ea1fd27aaa973f05a7e5cd90a6c8fc50854f))

## [v2.0.0-beta.5](https://github.com/marcantondahmen/automad/commit/9b8583cb0590f60e2b49b563ec4bd52fdb0c70f3)

Wed, 31 Dec 2025 13:41:29 +0100

### New Features

- add options to define autoplay speed and hide controls in image slideshows ([d06a0cb7a](https://github.com/marcantondahmen/automad/commit/d06a0cb7a6fbe8ebf208375a6460b72ed56c5ed0))
- update standard lite theme ([54e6ef851](https://github.com/marcantondahmen/automad/commit/54e6ef851da718578a2d7aa1dbdeeea580d110b0))

## [v2.0.0-beta.4](https://github.com/marcantondahmen/automad/commit/dac18b736399250622db29cbb59e0de574279ae0)

Tue, 30 Dec 2025 10:10:32 +0100

### New Features

- update standard lite theme ([020af6c47](https://github.com/marcantondahmen/automad/commit/020af6c47f193285e92bc435d66b79600ab8fa10))

### Bugfixes

- fix global defaults when page blocks have been deleted ([fc859c239](https://github.com/marcantondahmen/automad/commit/fc859c239b2d290e567d2ed2c8056aff98178418))

## [v2.0.0-beta.3](https://github.com/marcantondahmen/automad/commit/6ed2dd73297385655ebcab749be03697e68c879e)

Mon, 29 Dec 2025 10:27:45 +0100

### Bugfixes

- fix resolving relative open graph image urls ([0e90a1d95](https://github.com/marcantondahmen/automad/commit/0e90a1d95b4bbe27c184fe4bf22be0780071f356))
- fix saving form data in modal dialogs ([3c9998242](https://github.com/marcantondahmen/automad/commit/3c9998242b7dbc23bf4c8fbefdf17ff466237466))
- improve filtering empty form data ([f8246e822](https://github.com/marcantondahmen/automad/commit/f8246e822b2805ca6343149534e8478c2a8900f7))
- update standard lite theme ([2e0bb977d](https://github.com/marcantondahmen/automad/commit/2e0bb977d1affecb307075766d6849e45dd58310))

## [v2.0.0-beta.2](https://github.com/marcantondahmen/automad/commit/2ef18ddadd0bba2a9dfafc83631fbff4f5fcfa4c)

Thu, 25 Dec 2025 23:03:20 +0100

### Bugfixes

- update standard lite theme ([ea2100f88](https://github.com/marcantondahmen/automad/commit/ea2100f88a3bc249ca11ceb7262c311fc335aaa9))

## [v2.0.0-beta.1](https://github.com/marcantondahmen/automad/commit/323dc49a09cfc4851ab617afb7df3a6a7077c0f1)

Thu, 25 Dec 2025 22:37:44 +0100

### New Features

- add better styling for ordered table of contents ([d38cb028a](https://github.com/marcantondahmen/automad/commit/d38cb028a1466d5583eaf2cd5369e844a7ea1679))
- add sample content including quick start guide ([005978d2a](https://github.com/marcantondahmen/automad/commit/005978d2a2425c90a6189fb4333791a780e9ae48))
- replace legacy theme with new standard lite theme ([eba5eeed8](https://github.com/marcantondahmen/automad/commit/eba5eeed8f437439dd8a56d4a4a34d60f9b3aa33))

### Bugfixes

- fix callout block title in conversion dropdown ([ec36ab4b2](https://github.com/marcantondahmen/automad/commit/ec36ab4b268309b9556cf4f0076902d73086d98a))
- fix change detection in block data objects ([600d0eee2](https://github.com/marcantondahmen/automad/commit/600d0eee2556e89de8acce75ad2dc4a7b17ce015))
- fix inline tool issues caused by state update events inside component editor ([71d167ea5](https://github.com/marcantondahmen/automad/commit/71d167ea562f01806c65233713b96ecb46177616))
- fix layout section layouts for default sized content ([f20a64da0](https://github.com/marcantondahmen/automad/commit/f20a64da089e72ed7daafbd856b328d836bd27ca))

## [v2.0.0-alpha.53](https://github.com/marcantondahmen/automad/commit/ea6604c91b191a997e6ca89aabe922bb1a6f8dda)

Sun, 14 Dec 2025 12:02:04 +0100

### Bugfixes

- improve stability of dist workflow ([b203c8aaf](https://github.com/marcantondahmen/automad/commit/b203c8aaf2c836775ef7620b4e36c83ae34099e6))

## [v2.0.0-alpha.52](https://github.com/marcantondahmen/automad/commit/3a506b79373af1fe2cc5f78412a3f1b0b92ad8b8)

Sat, 13 Dec 2025 21:04:35 +0100

### New Features

- update cookie banner style and add button color options ([c7a17af12](https://github.com/marcantondahmen/automad/commit/c7a17af1267e0f03b3b5b80a6062cfc8e3ca091e))
- update inter font and editor-js ([694716dc0](https://github.com/marcantondahmen/automad/commit/694716dc0db7cad93685dd8dea991540ed30220f))
- update low-contrast dashboard theme ([07cd766d1](https://github.com/marcantondahmen/automad/commit/07cd766d1abb8c9d7d573c01fd7e89317f79d21b))
- update prism themes ([2288b891e](https://github.com/marcantondahmen/automad/commit/2288b891e0b6836b2a03592679af093ce3ef8456))

### Bugfixes

- disable in-page ui for api routes ([0174edf02](https://github.com/marcantondahmen/automad/commit/0174edf02ff0b3d6afeb3217e92d06bcaf67fd70))
- fix caption overlay showing up in slideshow when caption is empty ([4a0994d96](https://github.com/marcantondahmen/automad/commit/4a0994d96bbd02add3b13d4d0a90c7ff155cada8))
- fix card rendering in layout section blocks ([befc89fe5](https://github.com/marcantondahmen/automad/commit/befc89fe533db4d2d3beaf9a2c19a9c08306e3a1))
- fix code block rendering when no syntax theme is selected ([798ae6198](https://github.com/marcantondahmen/automad/commit/798ae6198ca180f39f00b1ec25b529236fa795d0))
- fix edge case render issues of in-page editing buttons ([d6f3a30cd](https://github.com/marcantondahmen/automad/commit/d6f3a30cdc4f3efff882ce3d281d8a6bdaa88b8a))
- fix file filter not being applied after files have been updated ([7b770c31d](https://github.com/marcantondahmen/automad/commit/7b770c31dd0c13532cd908436626ec595e09d960))
- fix focus trap in modal dialogs that are opened from an editor ([f59f10517](https://github.com/marcantondahmen/automad/commit/f59f10517095eef1bd5c270a0a6b5284520762fe))
- fix focusing active page in sidebar on reloads ([3faef16e5](https://github.com/marcantondahmen/automad/commit/3faef16e5ea2e948c4c3320731e1a853dd70618d))
- fix html entities in public pagelist api ([d3a3dd89e](https://github.com/marcantondahmen/automad/commit/d3a3dd89e293c2532d85f3334f027d74d6cb4271))
- fix item alignment in nested layout section blocks ([b0f3dbaae](https://github.com/marcantondahmen/automad/commit/b0f3dbaaee5718a382e46a9bc737f8d351b2535e))
- fix list block styles conflict with legacy themes ([8dc34393d](https://github.com/marcantondahmen/automad/commit/8dc34393d6d67bad1bf17b344a2947dc75ebdea4))
- fix package filter not being applied after installing or removing packages ([88f066276](https://github.com/marcantondahmen/automad/commit/88f066276653c7914f39dd761baa81a173daaf9d))
- improve log filtering ([9dbca869f](https://github.com/marcantondahmen/automad/commit/9dbca869f02641d65d6da303d25b82adc32fccbc))
- remove empty nodes from nested list block render output ([4cb752d14](https://github.com/marcantondahmen/automad/commit/4cb752d146638e65e1ab33544fab87979ab3ce00))
- remove paragraph blocks with only a line break as content ([5d4d89c2c](https://github.com/marcantondahmen/automad/commit/5d4d89c2c7a5f68878ef9216c91b9246806de871))

## [v2.0.0-alpha.51](https://github.com/marcantondahmen/automad/commit/3bfd7bd04690784bbffcb0cb8347a3fc1854dff0)

Sun, 23 Nov 2025 18:38:20 +0100

### New Features

- **stores**: discard draft whenever user editable content is equal in both publication states ([acc50891e](https://github.com/marcantondahmen/automad/commit/acc50891e41fe074c6f1c09afb8b520522971c68))

## [v2.0.0-alpha.50](https://github.com/marcantondahmen/automad/commit/c53b88c1edc37e44ef1598eeaf7c8c68bae21ecb)

Thu, 20 Nov 2025 22:19:30 +0100

### New Features

- add log:list and log:filter cli commands ([e7a32910f](https://github.com/marcantondahmen/automad/commit/e7a32910f45c3412b28c4f4bccdf17278e619cf1))
- make reading cache more robust against file corruption ([149f07a71](https://github.com/marcantondahmen/automad/commit/149f07a71811609873ead78ac2ade5cbb5c6c4e5))

### Bugfixes

- fix infinite publishing loop ([05cb8c95a](https://github.com/marcantondahmen/automad/commit/05cb8c95aafb921ef31eec676fb756361db5f1a1))

## [v2.0.0-alpha.49](https://github.com/marcantondahmen/automad/commit/8bec43a4d9686580f0b0bed489ef4f72e056ba3a)

Thu, 20 Nov 2025 10:46:19 +0100

### New Features

- improve default block styles ([241ec683b](https://github.com/marcantondahmen/automad/commit/241ec683baff81304d1123f784b6be4f8f215012))
- show version numbers of packages that are not installed ([6482517b5](https://github.com/marcantondahmen/automad/commit/6482517b507c6411cb50bee3edce3b86b463e106))
- support markdown in image captions ([59f74b95a](https://github.com/marcantondahmen/automad/commit/59f74b95a8cfe8ae5cd86ea891f118b87d080446))
- update standard theme ([3f1431f3c](https://github.com/marcantondahmen/automad/commit/3f1431f3c716c527628540029b53622d3c7e1370))
- update standard theme ([9ad081603](https://github.com/marcantondahmen/automad/commit/9ad081603afab00f9babd6d8a3d49808c32c99f0))

### Bugfixes

- fix font file location for open-graph image fonts ([2dff676ba](https://github.com/marcantondahmen/automad/commit/2dff676bad05439b5e5de6f9f573a43748ce90de))
- fix gallery captions that contain links ([4577c81e0](https://github.com/marcantondahmen/automad/commit/4577c81e05f30e0d30b9b6744920e4243755b0ad))
- fix layout section toolbar tooltips ([c305c7d1b](https://github.com/marcantondahmen/automad/commit/c305c7d1b577b018715f25cd760e9f6d7e091646))
- fix minor style issues ([95a0206d5](https://github.com/marcantondahmen/automad/commit/95a0206d57271ec10770c87c8142c789cdeca4d1))
- only create a single open-graph image for all 404 pages ([978395fb2](https://github.com/marcantondahmen/automad/commit/978395fb23897d092dd48fb43755cbe8de40c4c4))

## [v2.0.0-alpha.48](https://github.com/marcantondahmen/automad/commit/d137f256507bd6a43532b1a5d77d52affb4d5dd9)

Sat, 25 Oct 2025 19:18:20 +0200

### New Features

- update standard theme ([9a960fc00](https://github.com/marcantondahmen/automad/commit/9a960fc0011ec77772de02931872139b0c5b1313))

## [v2.0.0-alpha.47](https://github.com/marcantondahmen/automad/commit/3eefd64d3b7679c1394acf8891ddacdfa1917578)

Fri, 24 Oct 2025 19:09:30 +0200

### New Features

- add callout block type ([a7ff731af](https://github.com/marcantondahmen/automad/commit/a7ff731af340d0947f5b63e89b5ff9ebc46d8d8a))
- add collapsible section block type that can also be used as an accordion ([df9a358bf](https://github.com/marcantondahmen/automad/commit/df9a358bfbb800250c5170757b387cb90382487a))
- add KaTeX block type and support for inline KaTeX ([28d1c7323](https://github.com/marcantondahmen/automad/commit/28d1c7323dec0d700a307a073f89e268debc6b88))
- add loading animations for page duplication and switching templates ([d96ce5136](https://github.com/marcantondahmen/automad/commit/d96ce5136e13d47379af3a2d6d57a120e58a5af6))
- add option to add an alt attribute to an image block ([3cef0e9e7](https://github.com/marcantondahmen/automad/commit/3cef0e9e77de18939a79c2b4142a877fd6156ff8))
- add option to set a document language when language routing is disabled ([a1afd64ec](https://github.com/marcantondahmen/automad/commit/a1afd64ec593b204492a337085464ad660c40b7c))
- improve default block styles ([ebdba3db7](https://github.com/marcantondahmen/automad/commit/ebdba3db736403098c9b248b8672ef21b52a84f7))
- improve overscroll behavior of the dashboard sidebar ([b450947ac](https://github.com/marcantondahmen/automad/commit/b450947acd30b22f16e21767c05ae57b6a9e11af))
- migrate webpack configuration to esbuild for building esm bundles ([a4da35ef1](https://github.com/marcantondahmen/automad/commit/a4da35ef1e5a15b63aeae8ec6c1a7bf08633a16c))
- show loading cursor also during async fetches ([fcee7a6b7](https://github.com/marcantondahmen/automad/commit/fcee7a6b72bf9c17091dd448fd582dd26ef073d5))
- store automad version in page data instead of editor data ([d0c295a63](https://github.com/marcantondahmen/automad/commit/d0c295a632fd7691268b93b93918f55803972afb))
- update automad-editorjs ([42df278b4](https://github.com/marcantondahmen/automad/commit/42df278b460b2c87ccda2e84c6fa7cd969caddd3))
- update dashboard color schemes ([68c87b912](https://github.com/marcantondahmen/automad/commit/68c87b9125607aacd2d03bc512c4a6c53a5899ce))
- update sortable tree package ([227c71e22](https://github.com/marcantondahmen/automad/commit/227c71e228001f5339f372218cdaf873c869e70c))

### Bugfixes

- correctly destroy sortable tree instances ([df2e6ae03](https://github.com/marcantondahmen/automad/commit/df2e6ae03c86f35e99da8b1e4ee4ca318c796d98))
- fix block editor content styles ([ab2c09d9f](https://github.com/marcantondahmen/automad/commit/ab2c09d9f1bc81178d720b7525200ca0177451fd))
- fix double encoding of ampersand characters in meta tags ([b5c9b3183](https://github.com/marcantondahmen/automad/commit/b5c9b31837e503163c213e346886c890d27edf3a))
- fix line breaks in table block ([e5a699f67](https://github.com/marcantondahmen/automad/commit/e5a699f67d1f9ac2d38ecb1ad93722bdf89d2d27))
- fix tagify events ([df9944495](https://github.com/marcantondahmen/automad/commit/df994449575805c2d916a68d29d671b8f540ad7c))
- improve removal of event listeners on route change ([a72a80f9f](https://github.com/marcantondahmen/automad/commit/a72a80f9ffaa0866acd62bb08ae01fea2d807c23))

## [v2.0.0-alpha.46](https://github.com/marcantondahmen/automad/commit/dfe8a83d3e2f108dcd1b9fbb503371d4060c4839)

Tue, 23 Sep 2025 19:07:13 +0200

### Bugfixes

- fix rendering of inter font ([9aae73f8c](https://github.com/marcantondahmen/automad/commit/9aae73f8c4a8a544a08fac2e846068c6cd88c5af))
- fix setting variables in custom user defined snippets and blocks ([55543a67d](https://github.com/marcantondahmen/automad/commit/55543a67da7ce342e4b78f082346a4299a7cf041))

## [v2.0.0-alpha.45](https://github.com/marcantondahmen/automad/commit/69b324164320daff8f1f4277c25b43d61aa607b5)

Sun, 21 Sep 2025 18:12:38 +0200

### New Features

- find first image in page also when being part of a gallery or slideshow block ([85c635fc3](https://github.com/marcantondahmen/automad/commit/85c635fc30cf5f12f1fe0bde3e5a28b0984150fc))
- only inject block assets when needed ([7bc6a1a31](https://github.com/marcantondahmen/automad/commit/7bc6a1a31997ff7c09d325fe817afea2c8656fa2))
- only inject consent check assets when needed ([5b72b99e0](https://github.com/marcantondahmen/automad/commit/5b72b99e0256a8719fd9f75ca823781187d4528e))
- update standard theme ([eab254143](https://github.com/marcantondahmen/automad/commit/eab254143f3a62a9aaa9a2dfe3eed62c0deec6c3))

### Bugfixes

- fix broken event handlers in the image collection component after being moved around in the dom ([4daac0b35](https://github.com/marcantondahmen/automad/commit/4daac0b35a4edc78454df128b12fd6349148a75c))
- fix double invocation of the set method in templates ([e5d3c1329](https://github.com/marcantondahmen/automad/commit/e5d3c1329fae1d3e3bf9b0fc8484e0c118f8c0dc))
- fix rendering error when an empty image block is added to a page ([94bdec468](https://github.com/marcantondahmen/automad/commit/94bdec468616e720141629ca46d850fefbe1f70a))
- fix twitter card meta tag ([28eec2e2c](https://github.com/marcantondahmen/automad/commit/28eec2e2c104831d4c48da64c31bd15fa54b2afb))
- fix twitter embeds ([b273e896c](https://github.com/marcantondahmen/automad/commit/b273e896cc4bef7f3ef86f9df6823b7e5a52a985))
- improve injection of inpage edit buttons ([0d85722e2](https://github.com/marcantondahmen/automad/commit/0d85722e21d0cba130c8d2309b4f0493a1102eb3))

## [v2.0.0-alpha.44](https://github.com/marcantondahmen/automad/commit/748226a4e2161f346f06bec274d841ca18e048de)

Mon, 8 Sep 2025 21:12:38 +0200

### New Features

- update standard-v1 theme ([31cb4518f](https://github.com/marcantondahmen/automad/commit/31cb4518f9d80f447c5be841a5023449aa326ffe))

### Bugfixes

- allow decimal values in number and unit fields ([80d22771d](https://github.com/marcantondahmen/automad/commit/80d22771de7b7cdda019d4dcfddcc8593ad3fd42))
- fix asset injections when templates have whitespace at the top ([dd908a67e](https://github.com/marcantondahmen/automad/commit/dd908a67e6346a8e0aa219959bb2c7ebca5403e1))
- fix indicator link for outdated packages ([6b9a8607c](https://github.com/marcantondahmen/automad/commit/6b9a8607c9989c9a03f57bd757e9d7a491762b37))
- refactor template processor snippet flag and fix inheritance when using inc function ([e5b9b3af4](https://github.com/marcantondahmen/automad/commit/e5b9b3af43053acfee61539a51e2e387113a49d2))

## [v2.0.0-alpha.43](https://github.com/marcantondahmen/automad/commit/197f610b6c0e53b44ccb69476c384504a6dc7b74)

Fri, 5 Sep 2025 20:37:24 +0200

### New Features

- add config options to define custom webp and png qualities ([fb14d7ad7](https://github.com/marcantondahmen/automad/commit/fb14d7ad779a45ed055c92b7914e1361029cbaec))
- add custom helper function for including template files inside native php functions ([b89c3777e](https://github.com/marcantondahmen/automad/commit/b89c3777e0535e621039789a54574a61db654aab))
- add global helper that can register a custom function inside templates ([1c207211c](https://github.com/marcantondahmen/automad/commit/1c207211cb1a60dde99a4f194affe4fd589504eb))
- add option to reference other select field options by name ([571b1b5ba](https://github.com/marcantondahmen/automad/commit/571b1b5ba62061ba3f0ee9accaaa5a2bd45e9887))
- add option to wrap custom php code in simple functions that can be invoked like any other extension ([3f07aa12e](https://github.com/marcantondahmen/automad/commit/3f07aa12e710c65b56a664837ba047f6997ef13e))
- update package registry ([0af30cca1](https://github.com/marcantondahmen/automad/commit/0af30cca1ee0df8b674037e1d6acc15a6f970ba7))

### Bugfixes

- show option to revert a block to the default layout ([5f75f7088](https://github.com/marcantondahmen/automad/commit/5f75f7088a0dcaf579dca34aa72a5b88300c13de))

## [v2.0.0-alpha.42](https://github.com/marcantondahmen/automad/commit/8f2508c184a1e352ca3c04c6b73c8be1395d98cb)

Sat, 16 Aug 2025 20:43:49 +0200

### Bugfixes

- fix number unit input fields ([679c168f3](https://github.com/marcantondahmen/automad/commit/679c168f34bdc4890ee3b452079893fa9a0ebe11))
- fix section block preview rendering ([43547af08](https://github.com/marcantondahmen/automad/commit/43547af0813da81630bf0b0f7fbf6caf443451ce))

## [v2.0.0-alpha.41](https://github.com/marcantondahmen/automad/commit/369104b6587c71c37b9e6f2714e532419cdad0ff)

Sat, 16 Aug 2025 20:18:40 +0200

### Breaking Changes

- remove option to make a section block match the row height in a flex layout and fix stretch flex layout in a parent section ([873686df6](https://github.com/marcantondahmen/automad/commit/873686df66418aeb442eecd2fcf9cc78603443d5))

### New Features

- add option to fill out the entire rectangle when using the row layout of the gallery block ([f44920e6e](https://github.com/marcantondahmen/automad/commit/f44920e6ebf4680e272c4360af8ec60f35686eb2))

### Bugfixes

- fix field filters in customization tab ([ecec9f56e](https://github.com/marcantondahmen/automad/commit/ecec9f56e06a9b9c84b234aeaa1230a650827156))
- fix issue with filtering empty tune data ([4cada3d24](https://github.com/marcantondahmen/automad/commit/4cada3d240d59e3788af533781a40f6035c7ac3d))
- fix rendering of gallery blocks ([c0685a7d7](https://github.com/marcantondahmen/automad/commit/c0685a7d773f09807a3d3a1f5678f74d0bc4da10))
- remove option to make a section block match the row height in a flex layout and fix stretch flex layout in a parent section ([873686df6](https://github.com/marcantondahmen/automad/commit/873686df66418aeb442eecd2fcf9cc78603443d5))

## [v2.0.0-alpha.40](https://github.com/marcantondahmen/automad/commit/c82e048885f52e5e7638a05ea455ec4b8280956a)

Sun, 3 Aug 2025 15:25:26 +0200

### New Features

- add readme files for cache and config directories about avoiding temporary and sensitive information being version controlled ([322d2e033](https://github.com/marcantondahmen/automad/commit/322d2e033ec1e2147874017ebd9d065157dbf619))

## [v2.0.0-alpha.39](https://github.com/marcantondahmen/automad/commit/0302368d66f2c2131f7d55fa95bc26750c6d5532)

Sun, 3 Aug 2025 13:45:56 +0200

### New Features

- add separate .gitignore files for cache and config directories ([465e5e34f](https://github.com/marcantondahmen/automad/commit/465e5e34f7f70bfce438b28ff9898119d8664bf9))
- filter out empty tune data when saving blocks ([389d504ad](https://github.com/marcantondahmen/automad/commit/389d504ad45f66ea7fd5f8c98308631f522d854f))
- improve block editor ui including icons and toolbars ([93b8eb8c1](https://github.com/marcantondahmen/automad/commit/93b8eb8c1e1fc36e35801cb4d2d3ee09bf558487))
- improve stability of block editor when corrupted data is used for initialization ([693a15b83](https://github.com/marcantondahmen/automad/commit/693a15b83161cfb5d0de9ad8fdaef44da83a05ca))
- update editor.js ([d2361cf56](https://github.com/marcantondahmen/automad/commit/d2361cf5695d56d96b0153c2f56b2ce2ba379d95))

## [v2.0.0-alpha.38](https://github.com/marcantondahmen/automad/commit/2af5de625e62ee90d005a897618795c3824284f2)

Sun, 29 Jun 2025 17:43:58 +0200

### Breaking Changes

- merge shared and page customizations ([ad4c9022e](https://github.com/marcantondahmen/automad/commit/ad4c9022e6fbe58a175c93f159f2d51bb26b191c))

### New Features

- add option to shorten a field value in the public pagelist api ([07448f26b](https://github.com/marcantondahmen/automad/commit/07448f26b1613d4681e31b061e708ccb0772d0c0))
- improve composer compatibility ([f47d923b9](https://github.com/marcantondahmen/automad/commit/f47d923b9907ea6469f3f118c27ef9091fef51bd))
- render content in public pagelist api route and optionally strip tags ([e7f63afae](https://github.com/marcantondahmen/automad/commit/e7f63afaed6f26e7235bf4e38b673ad042567cca))
- merge shared and page customizations ([ad4c9022e](https://github.com/marcantondahmen/automad/commit/ad4c9022e6fbe58a175c93f159f2d51bb26b191c))

### Bugfixes

- fix missing alert box for empty trash ([e8be555fd](https://github.com/marcantondahmen/automad/commit/e8be555fdc45618a2e45017562205b54b613a5f2))
- ignore html tags when searching ([6a973a040](https://github.com/marcantondahmen/automad/commit/6a973a0402965c68061ab12fb45568bf222f5745))
- update ignored fields in search model ([026c8257c](https://github.com/marcantondahmen/automad/commit/026c8257c72e233103dfeb51c8c2bbd001fc97c6))

## [v2.0.0-alpha.37](https://github.com/marcantondahmen/automad/commit/b7160ecffc21255e0b9b4e090c14b2bc8f855be0)

Fri, 30 May 2025 21:30:59 +0200

### Breaking Changes

- use new curated registry for package manager that only includes a selection of themes and no longer supports extensions ([a300042dd](https://github.com/marcantondahmen/automad/commit/a300042dd6e8a0a98092236b092d3557856ffa97))

### New Features

- use new curated registry for package manager that only includes a selection of themes and no longer supports extensions ([a300042dd](https://github.com/marcantondahmen/automad/commit/a300042dd6e8a0a98092236b092d3557856ffa97))

### Bugfixes

- throw error during repository installation when auth is missing ([d41fa1bed](https://github.com/marcantondahmen/automad/commit/d41fa1bed8bac656ec6ffffcb0b87656aa0e623a))

## [v2.0.0-alpha.36](https://github.com/marcantondahmen/automad/commit/73da6a57aec98c8b3bc5c11cd304cfbd9a551513)

Sat, 17 May 2025 15:12:01 +0200

### Breaking Changes

- the standard php date format syntax can now also be used for localized dates, the icu syntax is no longer supported ([f904be4b1](https://github.com/marcantondahmen/automad/commit/f904be4b10dc81626b0679c7bf5d4ba757a97990))

### New Features

- the standard php date format syntax can now also be used for localized dates, the icu syntax is no longer supported ([f904be4b1](https://github.com/marcantondahmen/automad/commit/f904be4b10dc81626b0679c7bf5d4ba757a97990))

### Bugfixes

- clear cookies, local storage and session storage after reloading page when consent is revoked ([89e3eb13e](https://github.com/marcantondahmen/automad/commit/89e3eb13e7b52f257afb6b12fdd3dbd5a58eb53c))

## [v2.0.0-alpha.35](https://github.com/marcantondahmen/automad/commit/8ad5c216bc5e8ecccfd1c5c821f91986a2fc4029)

Wed, 14 May 2025 21:02:19 +0200

### Bugfixes

- fix removal of cookies for certain domains when consent is revoked ([d33402098](https://github.com/marcantondahmen/automad/commit/d33402098960399f5a1de597270e23ec63ba3feb))

## [v2.0.0-alpha.34](https://github.com/marcantondahmen/automad/commit/f2ca0dc3d25cfea14a895f7008f353af97fa9cb0)

Sat, 10 May 2025 09:13:41 +0200

### New Features

- **consent**: add option to customize consent placeholder text ([c1b3fba3c](https://github.com/marcantondahmen/automad/commit/c1b3fba3cb50d537ca1caf3a01191e79a113b95c))
- **gallery**: improve masonry render engine precision ([27282edf2](https://github.com/marcantondahmen/automad/commit/27282edf2175405129b9f5173b82363944e26cfd))

### Bugfixes

- fix select inputs in safari ([8bb775f44](https://github.com/marcantondahmen/automad/commit/8bb775f442acc8297aa19e1efe003580717ed4fa))
- **consent**: fix consent banner border style ([0d33e167b](https://github.com/marcantondahmen/automad/commit/0d33e167b3b2af72a2fff022516d4039e78732ef))

## [v2.0.0-alpha.33](https://github.com/marcantondahmen/automad/commit/60b6ec6d92baf1b53d1746bb22db5ab443a49f91)

Thu, 8 May 2025 21:48:48 +0200

### New Features

- **consent**: add option to revoke cookie consent ([f73b235bf](https://github.com/marcantondahmen/automad/commit/f73b235bf8c42704962095ee44a044ba2279cc91))

### Bugfixes

- **consent**: fix breaking script tags when js content contains a greater-than symbol followed by letters ([2ccf78524](https://github.com/marcantondahmen/automad/commit/2ccf78524f2b417c16790c393b81315cdd11c849))

## [v2.0.0-alpha.32](https://github.com/marcantondahmen/automad/commit/9e0d721c135b900ffd410248ab92ceab0ed9e4bb)

Wed, 7 May 2025 22:43:47 +0200

### New Features

- add options to customize the cookie banner text, button labels and colors ([7fcbff95c](https://github.com/marcantondahmen/automad/commit/7fcbff95c7714022db64218c424295137a43a808))

### Bugfixes

- fix jumpbar link to community packages section ([70fcc98b1](https://github.com/marcantondahmen/automad/commit/70fcc98b137356a7f0b688935978017596e333dc))
- fix missing message when there are no search results ([3326a0afc](https://github.com/marcantondahmen/automad/commit/3326a0afcd6c2ecc761f885e02cb0009c5ac578f))
- only set composer auth environment variable when not being empty ([e1ebd8406](https://github.com/marcantondahmen/automad/commit/e1ebd840622489455b6cd1db9a1c44c8b7e153ed))
- prevent removal of packages that are dependencies of other packages ([02541a591](https://github.com/marcantondahmen/automad/commit/02541a591fdebacc5b357f212e84fbcd55ee6f7f))

## [v2.0.0-alpha.31](https://github.com/marcantondahmen/automad/commit/429432c6273489f0c9d4f832fdeef5d1cc28fba7)

Mon, 5 May 2025 19:36:37 +0200

### Bugfixes

- fix cookie consent banner styles ([76eac5d14](https://github.com/marcantondahmen/automad/commit/76eac5d149f704892e526b586984e7e52546aeb4))

## [v2.0.0-alpha.30](https://github.com/marcantondahmen/automad/commit/8d917d3cc8ceacdb3c6544cae95ba942a3d75991)

Sun, 4 May 2025 20:36:35 +0200

### Bugfixes

- fix package manager links in jumpbar dialog ([c0c716c1e](https://github.com/marcantondahmen/automad/commit/c0c716c1e922d82e064861a145395bf4e399996a))

## [v2.0.0-alpha.29](https://github.com/marcantondahmen/automad/commit/c5770192f8222f9f438aa90197772922c9c26c9d)

Sun, 4 May 2025 20:23:06 +0200

### Bugfixes

- fix error when fetching composer phar ([2df7c663c](https://github.com/marcantondahmen/automad/commit/2df7c663c8a0f04a97531eb65369e11c1c70e353))

## [v2.0.0-alpha.28](https://github.com/marcantondahmen/automad/commit/3af47b31360b3b43e8c0b2f38ad9c355f2154617)

Sun, 4 May 2025 20:12:16 +0200

### New Features

- add option to install private packages from github or gitlab using the dashboard ([c8f743248](https://github.com/marcantondahmen/automad/commit/c8f74324811ad6e71e45e126552ed9718cc4f5d9))
- automatically show cookie consent banner for embedded content ([99da3b1bf](https://github.com/marcantondahmen/automad/commit/99da3b1bf0125586317cd39762e6b60fc97086da))

### Bugfixes

- fix broken embed block services ([020ecde25](https://github.com/marcantondahmen/automad/commit/020ecde25c97d30a06c189a1d00208fc02a68a0b))
- fix empty debug log in api responses when debugging is disabled ([41fe627cf](https://github.com/marcantondahmen/automad/commit/41fe627cfae25d13b0ab911959c2ef607c9ddba4))
- fix twitter embed blocks ([0119fefb0](https://github.com/marcantondahmen/automad/commit/0119fefb0eb49e257052f64b1050fb458c42afe0))

## [v2.0.0-alpha.27](https://github.com/marcantondahmen/automad/commit/90f7f576f2bddee086ef1cbdcf6d2a2a123fef13)

Mon, 21 Apr 2025 20:38:50 +0200

### New Features

- add grid layout option for gallery blocks ([673fe8adb](https://github.com/marcantondahmen/automad/commit/673fe8adb0f3c437afbf5e9e99b4d99550afd7d5))
- improve spam protection and form validation of mail block ([255d6d5be](https://github.com/marcantondahmen/automad/commit/255d6d5be64e67b7a637c6e067eb275aea808ba2))

### Bugfixes

- fix backwards compatibility with PHP 8.2 ([27d5f54a6](https://github.com/marcantondahmen/automad/commit/27d5f54a6221d915fbc7223b761687380d4d6fea))
- fix row layout in gallery blocks ([2c45ae909](https://github.com/marcantondahmen/automad/commit/2c45ae9096bd01acd4b2883a979845b4b2cbbd99))

## [v2.0.0-alpha.26](https://github.com/marcantondahmen/automad/commit/de473357c8cf266a97a8daf104c5922c747eabb7)

Mon, 14 Apr 2025 21:53:30 +0200

### Bugfixes

- fix empty slideshow captions showing up on hover ([266783264](https://github.com/marcantondahmen/automad/commit/2667832641795d7c0835dd53b38c8f17ba41e02d))

## [v2.0.0-alpha.25](https://github.com/marcantondahmen/automad/commit/34d9c1dd4d1bea8223fba1b50cb4b14c11cbf000)

Sun, 13 Apr 2025 16:05:17 +0200

### New Features

- add i18n support for themes ([ce917910d](https://github.com/marcantondahmen/automad/commit/ce917910d98f1f9972f9aa296d3f93f906942cbf))
- add option to move files between pages ([f5738c4d1](https://github.com/marcantondahmen/automad/commit/f5738c4d1dcd621b3a542e53a303f0a2909dfe2c))
- add video block type ([db4ed58aa](https://github.com/marcantondahmen/automad/commit/db4ed58aa76de118548477a31cf06c1ea0a55cfc))
- show captions in slideshow blocks ([87b01bd73](https://github.com/marcantondahmen/automad/commit/87b01bd73fd2b832fdbb733cc19c43e76effa1c1))

### Bugfixes

- convert special characters inside meta tags to html entities ([2d142b9a8](https://github.com/marcantondahmen/automad/commit/2d142b9a8fd7f765b102962f6a605510fee9511f))
- fix broken image url when pasting image into shared content ([d78b2a031](https://github.com/marcantondahmen/automad/commit/d78b2a031a76ea7df14734105bd9e98dacc91d70))
- fix referrerpolicy for linked images ([5ef485f4e](https://github.com/marcantondahmen/automad/commit/5ef485f4ec8f19980448f79dae10adb9babf4be1))

## [v2.0.0-alpha.24](https://github.com/marcantondahmen/automad/commit/3718e8103c1bb2868a1e94137f9c44d65bc0d212)

Mon, 31 Mar 2025 19:11:08 +0200

### New Features

- add option to upload images inside the image picker modal ([83b58af5c](https://github.com/marcantondahmen/automad/commit/83b58af5c6a86ba079d3b65737d01643f43c06d8))
- add support for pasting and dragging images to the block editor ([9707ac2e4](https://github.com/marcantondahmen/automad/commit/9707ac2e48e534f985b8e78b5bacba041504e13c))
- bundle prism themes instead of using unpkg cdn ([19a2f81d6](https://github.com/marcantondahmen/automad/commit/19a2f81d641aaaf13313a6cfdb81778b07aa7870))
- **ui**: display block template files in human readable form ([4478818db](https://github.com/marcantondahmen/automad/commit/4478818db261a9533afee2754322ce81aefa61bd))

### Bugfixes

- display fields in the dashboard that are inside overwritten snippet includes ([7205533ee](https://github.com/marcantondahmen/automad/commit/7205533eef3caf3ccd76bb162ae4da95482c8aa1))
- fix resolving includes inside snippets that are defined in separate files ([12843fef0](https://github.com/marcantondahmen/automad/commit/12843fef019b4d8d524f603138cc2774b348ae21))

## [v2.0.0-alpha.23](https://github.com/marcantondahmen/automad/commit/569a77384abd28e4ef50fea71b00c998511377dd)

Mon, 24 Mar 2025 23:52:57 +0100

### New Features

- add new automad syntax theme ([b75336032](https://github.com/marcantondahmen/automad/commit/b753360329405d2f5849e135f7c36ccfa5014773))

## [v2.0.0-alpha.22](https://github.com/marcantondahmen/automad/commit/393a06788c7c978366e5c7e61bf7fab169b7d639)

Sun, 16 Mar 2025 13:15:06 +0100

### Bugfixes

- make composer installation for package manager more stable ([1beffd9bd](https://github.com/marcantondahmen/automad/commit/1beffd9bd4fbe63ed89718a4dcbb69e1e36916b5))

## [v2.0.0-alpha.21](https://github.com/marcantondahmen/automad/commit/7a15498c0005a8e86c83bca00052b806be511ef9)

Sun, 16 Feb 2025 15:08:43 +0100

### New Features

- bring back full error reporting when debugging is enabled ([0bdcc1b7d](https://github.com/marcantondahmen/automad/commit/0bdcc1b7dbec5040e9e1a4f0335ad6c896996a46))
- enable page caching also when get, post or session are not empty ([38cd4725e](https://github.com/marcantondahmen/automad/commit/38cd4725e66306805b819e0edc674519721ec422))

### Bugfixes

- fix navigating to the homepage from the dashboard in safari ([a6d809e1f](https://github.com/marcantondahmen/automad/commit/a6d809e1f4cdd945f731c712d2e802b2d1927789))

## [v2.0.0-alpha.20](https://github.com/marcantondahmen/automad/commit/098ebe45aaa2581f18a3437732a1f744d0d9efd6)

Mon, 10 Feb 2025 21:02:46 +0100

### Bugfixes

- fix infinite loop in breadcrumb api when editing pages with secondary language in dashboard and language routing is enabled ([cf44ff921](https://github.com/marcantondahmen/automad/commit/cf44ff921f9cc9f85c17fe7778ac79c54fec62c2))

## [v2.0.0-alpha.19](https://github.com/marcantondahmen/automad/commit/a5c13210580525ed730c5bbbd7a857a90fbb2b74)

Sun, 9 Feb 2025 13:23:36 +0100

### New Features

- allow certain configuration settings to be defined as environment variables ([1b68cbbd1](https://github.com/marcantondahmen/automad/commit/1b68cbbd1407be158b25f55304555e5d7dfdc697))
- include actual configuration and server environment in json log files ([268cd8754](https://github.com/marcantondahmen/automad/commit/268cd87543cf70f86de9d86c29c6b636e4a160a2))

## [v2.0.0-alpha.18](https://github.com/marcantondahmen/automad/commit/029e285078186a32457af925769a2338de641372)

Sat, 8 Feb 2025 14:22:11 +0100

### New Features

- add configuration option to enable open_basedir restriction ([4d067f7ea](https://github.com/marcantondahmen/automad/commit/4d067f7ea6b0fc5e7e8a862f3815c5af33e2dd37))
- add option to add account details when creating users with the console ([bafa155ea](https://github.com/marcantondahmen/automad/commit/bafa155eaad021f2f6656f6deb0928837ba58585))
- add option to hide caching, debug and mail settings from users ([824ebc7f5](https://github.com/marcantondahmen/automad/commit/824ebc7f597893734a255940bf2d1bf9f12ec442))
- add option to put server in maintenance mode and make content read-only ([1cf051b9c](https://github.com/marcantondahmen/automad/commit/1cf051b9c8f2a6164ccfa3f6c82d52746e634c54))
- improve console and add config commands ([3cebd17f6](https://github.com/marcantondahmen/automad/commit/3cebd17f6620972d3f4ef976ae9b63d56c60d924))

## [v2.0.0-alpha.17](https://github.com/marcantondahmen/automad/commit/c9476f22fe75fbebdb2b0bceaf7f6336bc0ae683)

Sat, 1 Feb 2025 16:57:15 +0100

### New Features

- add reusable component block type ([254a62a2d](https://github.com/marcantondahmen/automad/commit/254a62a2d5816f65befd13906ec2b0ed72861846))
- add support for php 8.4 ([a8ff6ce06](https://github.com/marcantondahmen/automad/commit/a8ff6ce06899335b7779dc7313f552207f8ba460))
- ignore existing but empty path info server var when resolving request ([38315cd0a](https://github.com/marcantondahmen/automad/commit/38315cd0ade9560420b1d39d0207515221e1c06e))
- improve mail error messages ([639d35070](https://github.com/marcantondahmen/automad/commit/639d3507061cfd566e85c31e70c6cf1aaaead665))
- improve open-graph image style ([61df95c02](https://github.com/marcantondahmen/automad/commit/61df95c02fc761a04961940dcdde0c3a221d957f))
- replace urlify package with slugify ([dbdb3b581](https://github.com/marcantondahmen/automad/commit/dbdb3b5814d185b2516ef088f60d54985dc25290))
- revert merging localized homepage data with shared data ([5523abebe](https://github.com/marcantondahmen/automad/commit/5523abebe53f2704d089ef88deb03aa7117a2439))
- show component block content as read-only preview in editor ([174f9e2b9](https://github.com/marcantondahmen/automad/commit/174f9e2b97eb9ad900cc5ed010519f957067c540))
- use configured email for from field and visitor email for reply-to field ([10b3ef01d](https://github.com/marcantondahmen/automad/commit/10b3ef01d393c1c3df92091e21af3bcccc7fe43f))

### Bugfixes

- fix language routing for language codes with more than two characters ([dde411dee](https://github.com/marcantondahmen/automad/commit/dde411deec6c9acee3fd18be21f822a4ab0d2138))

## [v2.0.0-alpha.16](https://github.com/marcantondahmen/automad/commit/53cab745c3b45291f0c8a3e450543d10a38e9d98)

Sat, 14 Dec 2024 22:58:39 +0100

### New Features

- add charset meta tag to rendered pages automatically ([82512bcb2](https://github.com/marcantondahmen/automad/commit/82512bcb26dd269653507f55cda2d14a9badaf74))
- update standard theme to version 1.0.7 ([b78efaf24](https://github.com/marcantondahmen/automad/commit/b78efaf24748dae0d5ffe843902d788b01d3f0c8))

### Bugfixes

- fix layout section defaults ([91b0b0160](https://github.com/marcantondahmen/automad/commit/91b0b0160b5336cf409083ed851e9e07bee92f08))
- fix missing cache directory error when saving open-graph images ([f0b2f2f5c](https://github.com/marcantondahmen/automad/commit/f0b2f2f5c8ba8b302e1aee630b00b438f1027e50))
- fix missing email alter position in dom ([b2c09b01a](https://github.com/marcantondahmen/automad/commit/b2c09b01a141626adf4c1bcae82cee48eb49eb27))
- fix section block spacing ([4c0fd4654](https://github.com/marcantondahmen/automad/commit/4c0fd465409435dbb6d00909dbcff7a5eb2cdeff))
- fix tests ([1a19b1337](https://github.com/marcantondahmen/automad/commit/1a19b133719727f08bf04e35a66c49a95a97d581))
- fix text wrapping in code editor ([e190c5def](https://github.com/marcantondahmen/automad/commit/e190c5def5ef9de4c67f8cb461e83020fc495385))
- strip tags from meta tag content ([39551032f](https://github.com/marcantondahmen/automad/commit/39551032f9afb6514c3e5c9e5f79f6a2225a2245))

## [v2.0.0-alpha.15](https://github.com/marcantondahmen/automad/commit/5a52e1f46c54db96395f6dbe25ff9dd11af7c643)

Fri, 13 Dec 2024 18:00:44 +0100

### Bugfixes

- refactor build script ([fbfbc7058](https://github.com/marcantondahmen/automad/commit/fbfbc70581742ea47055fb1a287d43355b6c5e69))

## [v2.0.0-alpha.14](https://github.com/marcantondahmen/automad/commit/5431d379fb67c94a30eb1a0a4f50a9b7753ad4ab)

Fri, 13 Dec 2024 17:51:44 +0100

### Bugfixes

- fix bundle issues ([a9785e611](https://github.com/marcantondahmen/automad/commit/a9785e611e600c93690cbb435fe8c293891e11b3))

## [v2.0.0-alpha.13](https://github.com/marcantondahmen/automad/commit/53a594f06fbc7d169684399b9731a7f34b10a797)

Fri, 13 Dec 2024 17:34:21 +0100

### Bugfixes

- fix dist bundle issues ([516cfef45](https://github.com/marcantondahmen/automad/commit/516cfef458a2abc04243e113b948097972b72357))

## [v2.0.0-alpha.12](https://github.com/marcantondahmen/automad/commit/810d7bc99b06e09e36412fec3ecf22ea8052614c)

Fri, 13 Dec 2024 16:56:06 +0100

### Bugfixes

- fix missing fonts in dist bundle ([73e34b55e](https://github.com/marcantondahmen/automad/commit/73e34b55e8a8b646141cd84ccdc796afb29242f7))

## [v2.0.0-alpha.11](https://github.com/marcantondahmen/automad/commit/61449346db3c0b70109892daa2f987e3a913b2de)

Fri, 13 Dec 2024 16:10:26 +0100

### New Features

- add automatically generated open-graph image and tags when rendering pages ([fbdc8ac79](https://github.com/marcantondahmen/automad/commit/fbdc8ac79a1a68e674390a35c24969746216242a))
- add better notifications whenever a user has no associated email address ([f99bcc808](https://github.com/marcantondahmen/automad/commit/f99bcc8087cafb7461e2d17053e4a2eada6f8096))
- add number field type ([fae969487](https://github.com/marcantondahmen/automad/commit/fae969487d512787b3222b2db1268a9f7920e1d1))
- add support for custom logo in open-graph images ([7675b0905](https://github.com/marcantondahmen/automad/commit/7675b09050bc15b49db66ad458ed9de102d6d348))
- automatically add favicons and apple touch icon when existing ([b5bbd5439](https://github.com/marcantondahmen/automad/commit/b5bbd54399158bd03d256cf1e8699d3212aafda7))
- make prev and next selections work with language router and disable looping ([37fc8bf8b](https://github.com/marcantondahmen/automad/commit/37fc8bf8bd430cc95bf7e7b167859d189d871006))
- set title for 404 pages ([df3ca2b15](https://github.com/marcantondahmen/automad/commit/df3ca2b154e4e90e28fabf8146f2e4165e85a210))

### Bugfixes

- disable in-page editing on 404 pages ([c39522113](https://github.com/marcantondahmen/automad/commit/c3952211318e473cf2002427e430efe744f77596))
- fix breadcrumbs selection on multilingual sites ([390bfbb1c](https://github.com/marcantondahmen/automad/commit/390bfbb1c6d6d8c5a805de2a4c53ec2e4bb79e97))
- fix error in disk usage calculation when following broken symlinks ([07c360064](https://github.com/marcantondahmen/automad/commit/07c3600642c164f9b07909303f3af42556c2a990))
- fix finding first image in rendered blocks ([06ce168da](https://github.com/marcantondahmen/automad/commit/06ce168dae537c2b0a12b8d8690870b3e335cd9f))
- fix warning when purging cache across file systems ([e4a3a92ef](https://github.com/marcantondahmen/automad/commit/e4a3a92efcdb94d22809ede640ec46cd4db90d2a))
- **ui**: fix image links not being saved when using the autocomplete form ([dcbd537d9](https://github.com/marcantondahmen/automad/commit/dcbd537d916741bfb3aec330e1d777825828bb2c))
- **ui**: fix page reload when page tags are edited ([01db0d55e](https://github.com/marcantondahmen/automad/commit/01db0d55e8371f11e717dcfe09460f79d07d39a4))

## [v2.0.0-alpha.10](https://github.com/marcantondahmen/automad/commit/cc8976c207bcc937e18dab442a66f6bd10289ebd)

Sun, 24 Nov 2024 12:01:23 +0100

### New Features

- add download link to file cards ([461ece5e4](https://github.com/marcantondahmen/automad/commit/461ece5e4a39e3d038c56fbdc69d00129e9fcec9))
- add option to define the order of fields inside the dashboard in the theme.json file ([55d93ec1a](https://github.com/marcantondahmen/automad/commit/55d93ec1a0164c6c7ba51bcd88488e6c8bac0350))
- make sure that block ids are always unique in rendered html ([9f07136e8](https://github.com/marcantondahmen/automad/commit/9f07136e84fce6fc7306b57f479b5f625703e60c))

### Bugfixes

- fix download links in file info modal ([0b81320a4](https://github.com/marcantondahmen/automad/commit/0b81320a4b774e7055d1de5d0b5df5a27437d88d))
- fix navbar spacing in inpage edit form ([0fd31f749](https://github.com/marcantondahmen/automad/commit/0fd31f749ffccf14be8377d69db167dc75ae539f))
- fix position of inpage edit overlay in dom ([486a455ed](https://github.com/marcantondahmen/automad/commit/486a455ed3688fb0b5195c9307136a71c4889c8b))
- fix processing email addresses inside of markdown blocks ([af569f032](https://github.com/marcantondahmen/automad/commit/af569f032ff0ef47eef5a073042c4ace06ed2c26))
- fix small display alert being copied with editor content ([cb7a6c73a](https://github.com/marcantondahmen/automad/commit/cb7a6c73a387d12b126f2547361120fc1d42a58c))
- fix template name display in page data form ([451101ded](https://github.com/marcantondahmen/automad/commit/451101ded3cb4aa8b3e35467e300882b6d2f31b8))
- **ui**: fix button text overflow breaking card layouts ([2bdfe5fa3](https://github.com/marcantondahmen/automad/commit/2bdfe5fa30b8876812b9c2494233df4109aadc21))
- **ui**: fix datetime input field style on ios ([166e1dc7b](https://github.com/marcantondahmen/automad/commit/166e1dc7b434bf41fbdc5c3ce0f6a5ac74f224f5))

## [v2.0.0-alpha.9](https://github.com/marcantondahmen/automad/commit/c6118ae98545f0d2e2783f2894d1a6da00d57121)

Sat, 9 Nov 2024 19:24:22 +0100

### New Features

- add option to discard changes and revert content to the last published version ([2a40c1e74](https://github.com/marcantondahmen/automad/commit/2a40c1e74ef6fdf1301252774fb608595db104ea))
- add public pagelist api ([6967a5faa](https://github.com/marcantondahmen/automad/commit/6967a5faa2c2413495695a00231e0c799a543cf3))
- add select field type ([45a7e1569](https://github.com/marcantondahmen/automad/commit/45a7e156999873a494b9fb91eac05bfb99957e4f))
- improve handling of usernames and emails ([847b80aab](https://github.com/marcantondahmen/automad/commit/847b80aabc87cb7eeb4ca851de958bd63a26541c))
- purge unused fields when changing page templates ([1a23b56c4](https://github.com/marcantondahmen/automad/commit/1a23b56c42ed311d4fe16d99ebe74be5f6d1f66c))
- purge unused fields when changing the main theme ([b9f1da599](https://github.com/marcantondahmen/automad/commit/b9f1da599c93b3cafd8db820e2d78c0a92711ad9))
- **ui**: add undo and redo button tooltips ([e5def55b6](https://github.com/marcantondahmen/automad/commit/e5def55b62bb13608cea0dfe671034ec32caff00))
- **ui**: improve highlighting of matches in search results ([4586f54bb](https://github.com/marcantondahmen/automad/commit/4586f54bbd3d65a764f0fb8fd35d8925cef212d6))

### Bugfixes

- fix image editor button and modal window style issues ([2db554413](https://github.com/marcantondahmen/automad/commit/2db554413353aacbc39bdfc701175b1c832bda24))
- fix percentage unit input field ([b6df22c5f](https://github.com/marcantondahmen/automad/commit/b6df22c5f454213fe2ff727859802428824aeb52))
- **ui**: fix several styling issues ([3e0641ad8](https://github.com/marcantondahmen/automad/commit/3e0641ad813a34d74d14cb9973e60d3db62d2e1b))

## [v2.0.0-alpha.8](https://github.com/marcantondahmen/automad/commit/80de5b2483592d4a94a034292b560bbf7298de43)

Sun, 27 Oct 2024 19:34:06 +0100

### New Features

- add customization editor placeholders with shared values ([8aa92e3c6](https://github.com/marcantondahmen/automad/commit/8aa92e3c631f1f43fe7d3eecd18f9db1bea55962))
- hide block editor on small devices and show alert instead ([2b3f644ee](https://github.com/marcantondahmen/automad/commit/2b3f644ee2a3067b87d9170ac07b25c9cd62164f))
- improve customization field labels and add customization section info ([a08ce16df](https://github.com/marcantondahmen/automad/commit/a08ce16dff3a30225d0c01f080aa3789459a89f0))
- improve urls of remote images ([ab6514de1](https://github.com/marcantondahmen/automad/commit/ab6514de1dfd6d434aec7149aaf3e116b319bfde))
- merge data of localized home page with shared data when language router is enabled ([81165de58](https://github.com/marcantondahmen/automad/commit/81165de58b76a46ff2a4d903ef2fa15f710bc503))
- replace custom js and css file fields with custom html fields ([38be7bab4](https://github.com/marcantondahmen/automad/commit/38be7bab48f0825abbc36903dc90564eedfc968d))

### Bugfixes

- enable text wrap in code editors in order to fix invisble text ([fa107781c](https://github.com/marcantondahmen/automad/commit/fa107781caf211191979da38149844ae9246df5f))
- fix deleting image caption not triggering change event ([1960fb0be](https://github.com/marcantondahmen/automad/commit/1960fb0be7a30632cb15e247d93a18ae5b23a6a3))
- **i18n**: fix home page url when language router is enabled ([02391e2f1](https://github.com/marcantondahmen/automad/commit/02391e2f1df24b808e64778a0fdcd7edb1f57f8d))
- **ui**: fix disappearing block when dragging onto itself ([d3a3d4a9b](https://github.com/marcantondahmen/automad/commit/d3a3d4a9b3b25ce70ab2c69337d85c87b379abc4))
- **ui**: fix hidden dropdown items on small devices ([0800a93dc](https://github.com/marcantondahmen/automad/commit/0800a93dcb23c8cca07f753200c4d1d163711e80))
- **ui**: fix text overflow in jump bar ([03109a60c](https://github.com/marcantondahmen/automad/commit/03109a60c4ca18a2c00c4032cabe935861d279e1))
- **ui**: fix text overflow of autocomplete dropdowns ([45cd0b25d](https://github.com/marcantondahmen/automad/commit/45cd0b25d2383170d8e2cc3d85b58401b5b18b67))

## [v2.0.0-alpha.7](https://github.com/marcantondahmen/automad/commit/774d20584dd470555a61b3b2afd03261bf96e8f5)

Sun, 13 Oct 2024 20:56:43 +0200

### New Features

- add disk usage monitoring ([bd6495852](https://github.com/marcantondahmen/automad/commit/bd64958529e5fbb7251c7b77ff189310af9593bd))
- add option to define a disk quota ([de39719aa](https://github.com/marcantondahmen/automad/commit/de39719aacb7e84e5ec6377e4cc37cf96b8c9838))
- add option to filter the list of allowed packages ([b525156b2](https://github.com/marcantondahmen/automad/commit/b525156b2d49b327e70188ae1c6145904d57a7bc))
- deduplicate form submissions ([a6ded4e63](https://github.com/marcantondahmen/automad/commit/a6ded4e639f1f0b6dddda26e172891e5ae84b0c6))
- improve naming of resized images in cache ([075b45fec](https://github.com/marcantondahmen/automad/commit/075b45fec5a02cc56b1eb12964d8f9d6a591b095))

### Bugfixes

- fix dashboard redirections when saving pages the are aliases for the home page ([4cb37fd55](https://github.com/marcantondahmen/automad/commit/4cb37fd55757558c8666eb2886e08952ed0e7c6a))
- fix wrong file overwriting errors when editing page and shared data ([1e4903f09](https://github.com/marcantondahmen/automad/commit/1e4903f09af54c900f876da84a60d3bcca6a44eb))
- **blocks**: fix pasting and merging blocks ([c811131f9](https://github.com/marcantondahmen/automad/commit/c811131f9da6edb333f51c3495f46829be044739))
- **ui**: fix visibility of sidebar items on medium size devices ([de2e6fe40](https://github.com/marcantondahmen/automad/commit/de2e6fe402b2ce2801a2ba4bd632c38d16640fe7))

## [v2.0.0-alpha.6](https://github.com/marcantondahmen/automad/commit/6c607392b3fe02b202790bd496e109089525367b)

Sun, 15 Sep 2024 19:37:00 +0200

### New Features

- add customization fields for CSS and JS code and files ([660691c24](https://github.com/marcantondahmen/automad/commit/660691c2459c33750436a57e50ad7d8237b18e47))
- add support for remote webp images ([0f1885dd9](https://github.com/marcantondahmen/automad/commit/0f1885dd9d1236549d45b90a936e98ed24f39fab))
- move mail config to a separate file ([b48b25329](https://github.com/marcantondahmen/automad/commit/b48b253292e950dcbd74d8bd81f898e9933c31c2))
- **ui**: improve button loading animation ([7fbb813ef](https://github.com/marcantondahmen/automad/commit/7fbb813ef89b19da0b16662764da3fa914a9aa7c))

### Bugfixes

- fix processing of nested in-page editing buttons ([4fa5eb0d3](https://github.com/marcantondahmen/automad/commit/4fa5eb0d3cad40ee39338c975eb427b0c68c6674))
- **ui**: fix visibility of navbar items on medium size screens ([2f3258822](https://github.com/marcantondahmen/automad/commit/2f32588222c4829ca3fad8009d9093949f48360d))

## [v2.0.0-alpha.5](https://github.com/marcantondahmen/automad/commit/09e8864bdc5a62ba735aa0a7f08d358e92aaa735)

Sun, 30 Jun 2024 19:41:20 +0200

### New Features

- add better button loading state ([f2eaf3696](https://github.com/marcantondahmen/automad/commit/f2eaf369649fc0c311c2cb8b416031d26dd1a074))

### Bugfixes

- fix delete button state for empty file lists ([c9617f0ac](https://github.com/marcantondahmen/automad/commit/c9617f0ac080b94124bc2b7baae78f4c9d70d2ab))
- fix image previews when pretty urls are disabled ([2cc2afa80](https://github.com/marcantondahmen/automad/commit/2cc2afa806898b168e48e1657400b049950c9f5f))
- fix remote code execution vulnerability in file editor ([85e23bc67](https://github.com/marcantondahmen/automad/commit/85e23bc67aadb84df633c41ee782cd106e1413da))
- set proper response code when uploading unsupported file type ([66f369c30](https://github.com/marcantondahmen/automad/commit/66f369c30f015db819206a8459c0a131cfcd8f7d))
- **history**: fix missing revisions when using in-page edit mode ([4a87da80c](https://github.com/marcantondahmen/automad/commit/4a87da80c22aaecde932ee92ec458b49aaf40db7))

## [v2.0.0-alpha.4](https://github.com/marcantondahmen/automad/commit/ff40d45a283385b05eac7e5f2bea3936fe578d29)

Sat, 13 Apr 2024 00:13:36 +0200

### New Features

- add line numbers and copy button for code blocks ([ca6c70014](https://github.com/marcantondahmen/automad/commit/ca6c70014ba037a9efcd8cff9dd55a696a2a6f3a))
- add syntax highlighting for the automad template language ([94aefa355](https://github.com/marcantondahmen/automad/commit/94aefa355e6f150f0a4078c939a51aa8aa11c973))
- **engine**: add syntax highlighting for code blocks and markdown variables ([e9d14ae1d](https://github.com/marcantondahmen/automad/commit/e9d14ae1dcb2fce4efdd22b262ecc923364fccaa))
- **migration**: map legacy standard theme to new standard-v1 composer package ([94b3714fb](https://github.com/marcantondahmen/automad/commit/94b3714fb6a8b56a837cd653a20087ef8b669e48))
- **ui**: add syntax highlighting theme selection field to page and shared settings ([cf85d6ae8](https://github.com/marcantondahmen/automad/commit/cf85d6ae854bf0f0d2ed400fc388589ff02dc524))

### Bugfixes

- **blocks**: fix gallery counter and caption color ([9049b750e](https://github.com/marcantondahmen/automad/commit/9049b750e6d281aa687d60b95a79c611255f46a1))
- **core**: set cookie path to base url ([118bd1642](https://github.com/marcantondahmen/automad/commit/118bd16423030b00dbf295b4ff8185d75af15cf5))
- **dashboard**: fix image editor color select and modal styles ([aca720b55](https://github.com/marcantondahmen/automad/commit/aca720b5531cd15defa9f80106a8658251548c8a))
- **dashboard**: fix missing publish button on small devices ([8678ab32e](https://github.com/marcantondahmen/automad/commit/8678ab32e66fc2e5e551e899da3c8317198e2f88))
- **dashboard**: fix text selection colors ([1d7e3203e](https://github.com/marcantondahmen/automad/commit/1d7e3203e24a92981d3f0289cb08f539be254abf))
- **dashboard**: open in-page edit mode in same tab ([56e89b839](https://github.com/marcantondahmen/automad/commit/56e89b839c9f01271ca3fc957d72a01ee010c521))
- **engine**: fix missing strikethrough support in markdown fields ([f700a1be7](https://github.com/marcantondahmen/automad/commit/f700a1be79c8f048b8ebee137c8b11b5e14593fc))

## [v2.0.0-alpha.3](https://github.com/marcantondahmen/automad/commit/7f5ae3584e30a3c4e9c8d3430bf52a7c24e55a5a)

Thu, 29 Feb 2024 21:03:22 +0100

### New Features

- **console**: add migrate command for the migration of version 1 sites ([7403a58c8](https://github.com/marcantondahmen/automad/commit/7403a58c8ede73b18b960191f408926901a2f7ad))

### Bugfixes

- fix syntax highlighting colors ([d40291c37](https://github.com/marcantondahmen/automad/commit/d40291c376fdfd36fcec8961927d28148d3475ea))

## [v2.0.0-alpha.2](https://github.com/marcantondahmen/automad/commit/0b38cec48ca28bd6e6c78f9686e612923fcaefe0)

Sat, 24 Feb 2024 22:43:44 +0100

### New Features

- add option to install Automad manually ([6f0ee3a96](https://github.com/marcantondahmen/automad/commit/6f0ee3a96542fb26de6816430938ba2c5283f1df))

### Bugfixes

- fix homepage links for empty base urls ([22f35c4a5](https://github.com/marcantondahmen/automad/commit/22f35c4a5ac88bcfa55c5e254061ff8e59a22423))

## [v2.0.0-alpha.1](https://github.com/marcantondahmen/automad/commit/46ba17b955e9905c79a07b3673af40f1c4c30f71)

Mon, 19 Feb 2024 19:44:14 +0100

### Breaking Changes

- remove headless mode feature ([c79b377c8](https://github.com/marcantondahmen/automad/commit/c79b377c8e1dd2a815f46e7728aaa9ab7cce025b))
- **ui**: pages can be sorted and moved directly in the sidebar ([4579f83e1](https://github.com/marcantondahmen/automad/commit/4579f83e1d4bc5affb5dde7dc3a506c7e45e140f))
- change minimum required PHP version to 8.2 ([5efeb8e](https://github.com/marcantondahmen/automad/commit/5efeb8eb083544f7c437ea8c0540e2ea2895f0e6))

### New Features

- add ability to restore deleted pages ([c4067bac3](https://github.com/marcantondahmen/automad/commit/c4067bac3fb74ebecdb99e9dddce43495185e7a6))
- add result context when searching for pages ([63e838e88](https://github.com/marcantondahmen/automad/commit/63e838e88957ad47d98f66a0a05c6bb6c015a45d))
- add version history for pages ([2b139fba7](https://github.com/marcantondahmen/automad/commit/2b139fba7912608377e8626a5197a05c4d26d404))
- allow for running Automad behind a proxy ([414dd5aa2](https://github.com/marcantondahmen/automad/commit/414dd5aa24df1427fccd0ff7d722b3a528a57cd6))
- remove headless mode feature ([c79b377c8](https://github.com/marcantondahmen/automad/commit/c79b377c8e1dd2a815f46e7728aaa9ab7cce025b))
- use .json instead of .txt files to store page and shared data ([96a1f184a](https://github.com/marcantondahmen/automad/commit/96a1f184ab0435c82a1a382a8c3b8de5e3a2751d))
- use symfony/mailer for sending emails ([5efeb8e](https://github.com/marcantondahmen/automad/commit/5efeb8eb083544f7c437ea8c0540e2ea2895f0e6))
- **blocks**: add align items layout option for section blocks ([f7b7bed25](https://github.com/marcantondahmen/automad/commit/f7b7bed25119968cd8a0e67e60d633dc0052f3ae))
- **blocks**: add block duplication tune ([e52be1a57](https://github.com/marcantondahmen/automad/commit/e52be1a57ee0e64a455880a1f07a7ebedb4ee92a))
- **core**: add debug logging to json files ([fa2821212](https://github.com/marcantondahmen/automad/commit/fa2821212b1f77ef0927eb7292ffec3329d10481))
- **core**: add draft and published states for pages and shared content ([d1b539d57](https://github.com/marcantondahmen/automad/commit/d1b539d5754f8438ef854a1a2c3b3564edfb886e))
- **core**: add i18n support for multilingual sites ([b3f0bb505](https://github.com/marcantondahmen/automad/commit/b3f0bb505c71907179d920002ce47cf388ed8cf1))
- **core**: add support for webp images ([19cc81574](https://github.com/marcantondahmen/automad/commit/19cc81574c48c8b6b4560e1acd1c78383a8f09a2))
- **dashboard**: store translations in json files ([f3deae501](https://github.com/marcantondahmen/automad/commit/f3deae5010b53f38c75d78dd008321d0394ca508))
- **ui**: add dark mode for dashboard ([da343b8f9](https://github.com/marcantondahmen/automad/commit/da343b8f9011c06db72e861bf723363c954e1d85))
- **ui**: add field and file filter ([2ecf1c0b4](https://github.com/marcantondahmen/automad/commit/2ecf1c0b4a9a7173b3ccfdbe05d02222ed38b841))
- **ui**: add FileRobot image editor ([4bcf9bd52](https://github.com/marcantondahmen/automad/commit/4bcf9bd52bad5eb11eb859d99a329099cfcdbef3))
- **ui**: add password requirements check ([83e097103](https://github.com/marcantondahmen/automad/commit/83e097103b3cc0ac70a99e55fdb715d45ef75a3f))
- **ui**: implement undo functionality ([053a9c3f2](https://github.com/marcantondahmen/automad/commit/053a9c3f2c54e8a494a08e79011cc4a4cfd00f4b))
- **ui**: pages can be sorted and moved directly in the sidebar ([4579f83e1](https://github.com/marcantondahmen/automad/commit/4579f83e1d4bc5affb5dde7dc3a506c7e45e140f))
- **ui**: remove jQuery from NPM dependencies ([989b21fe5](https://github.com/marcantondahmen/automad/commit/989b21fe598fcc24d3f8383a21d2410559cebf02))
- **ui**: remove UIkit from Composer dependencies ([93a2bb7ee](https://github.com/marcantondahmen/automad/commit/93a2bb7ee0637dd6392e1f94fe076f49d0f88eca))
