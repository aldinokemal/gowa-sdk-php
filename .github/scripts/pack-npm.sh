#!/usr/bin/env bash
set -euo pipefail

generated=$1
tag=$2
commit=$3
tarball=$4
name=@aldinokemal2104/gowa-sdk-php
version=${tag#v}

if [[ ! "$tag" =~ ^v(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$ || ! "$commit" =~ ^[0-9a-f]{40}$ ]]; then
  echo 'Expected a stable GOWA tag and its commit SHA.' >&2
  exit 1
fi

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
package="$work/package"
install="$work/install"
mkdir -p "$package" "$install"
cp -R "$generated/lib" "$generated/docs" "$generated/composer.json" "$package"
sed '/^## API Endpoints/,$d' "$(dirname "$0")/../../README.md" > "$package/README.md"
sed -n '/^## API Endpoints/,$p' "$generated/README.md" >> "$package/README.md"

jq -n --arg name "$name" --arg version "$version" --arg tag "$tag" --arg commit "$commit" '{
  name: $name,
  version: $version,
  description: "Generated PHP SDK for GOWA",
  license: "Unlicense",
  repository: { type: "git", url: "git+https://github.com/aldinokemal/gowa-sdk-php.git" },
  files: ["composer.json", "lib", "docs"],
  publishConfig: { access: "public", registry: "https://registry.npmjs.org" },
  gowaSource: { repository: "aldinokemal/go-whatsapp-web-multidevice", tag: $tag, commit: $commit }
}' > "$package/package.json"

packed=$(npm pack "$package" --pack-destination "$work" --ignore-scripts --silent)
npm --prefix "$install" install "$work/$packed" --offline --ignore-scripts --no-package-lock --no-audit --no-fund >&2
installed="$install/node_modules/$name"
jq -e --arg name "$name" --arg version "$version" --arg tag "$tag" --arg commit "$commit" \
  '.name == $name and .version == $version and .gowaSource.tag == $tag and .gowaSource.commit == $commit' \
  "$installed/package.json" >/dev/null
cmp "$generated/composer.json" "$installed/composer.json"
cmp "$generated/lib/Api/AppApi.php" "$installed/lib/Api/AppApi.php"
test ! -e "$installed/vendor"
test ! -e "$installed/composer.lock"
mv "$work/$packed" "$tarball"
printf 'Built and verified %s\n' "$tarball"
