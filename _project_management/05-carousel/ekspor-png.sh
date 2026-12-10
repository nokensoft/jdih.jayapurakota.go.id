#!/usr/bin/env bash
# Ekspor 10 slide carousel menjadi PNG 1080x1350 di folder slides/ (Git Bash + Google Chrome).
# Pemakaian: bash ekspor-png.sh   (opsional: CHROME="/path/chrome.exe" bash ekspor-png.sh)
set -e
cd "$(dirname "$0")"
CHROME="${CHROME:-/c/Program Files/Google/Chrome/Application/chrome.exe}"
DIR="$(pwd -W 2>/dev/null || pwd)"
PROF="$(mktemp -d)"
mkdir -p slides
for i in $(seq 1 10); do
  nn=$(printf '%02d' "$i")
  "$CHROME" --headless=new --disable-gpu --hide-scrollbars --user-data-dir="$PROF" \
    --window-size=1080,1350 --force-device-scale-factor=1 --virtual-time-budget=4000 \
    --screenshot="$DIR/slides/slide-$nn.png" "file:///$DIR/carousel-fitur-utama.html?slide=$i" 2>/dev/null
  echo "slides/slide-$nn.png"
done
rm -rf "$PROF"
