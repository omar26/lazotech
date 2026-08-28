#!/usr/bin/env bash
set -euo pipefail

project_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
release_dir="$project_root/dist"

command -v zip >/dev/null 2>&1 || { echo "Error: zip no está instalado." >&2; exit 1; }

mkdir -p "$release_dir"
rm -f "$release_dir/lazotech.zip" "$release_dir/lazotech-core.zip"

(
  cd "$project_root/wp-content/themes"
  zip -qr "$release_dir/lazotech.zip" lazotech -x '*.DS_Store'
)

(
  cd "$project_root/wp-content/plugins"
  zip -qr "$release_dir/lazotech-core.zip" lazotech-core -x '*.DS_Store'
)

echo "Paquetes creados en $release_dir"

