#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

PLUGIN_SLUG="plusmagi-post-archives"
VERSION="1.0.0"
SOURCE_DIR="./SVN/trunk"
OUTPUT_DIR="./wp-assets"

mkdir -p "$OUTPUT_DIR"
ABS_OUT=$(cd "$OUTPUT_DIR" && pwd)

echo "📦 Building $PLUGIN_SLUG v$VERSION..."
rm -rf temp_build && mkdir -p "temp_build/$PLUGIN_SLUG"

# Use rsync if available for cleaner copy, else cp
if command -v rsync >/dev/null 2>&1; then
    rsync -a --exclude=".*" "$SOURCE_DIR/" "temp_build/$PLUGIN_SLUG/"
else
    cp -R "$SOURCE_DIR"/* "temp_build/$PLUGIN_SLUG/"
fi

# Nuclear option for hidden files
find temp_build -name ".*" -delete

# Zip with multiple exclusion patterns for safety
ZIP_FILE="$PLUGIN_SLUG-$VERSION.zip"
(cd temp_build && zip -rq "$ABS_OUT/$ZIP_FILE" "$PLUGIN_SLUG" -x "*.DS_Store" -x "__MACOSX" -x "*/.*" -x ".DS_Store")
rm -rf temp_build

echo "-----------------------------------------"
echo "✅ Build Complete!"
echo "📦 Full Path: $ABS_OUT/$ZIP_FILE"
echo "-----------------------------------------"
