#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 <product-folder-path> [output-zip-path]" >&2
  exit 1
fi

SOURCE_DIR="${1%/}"
if [[ ! -d "$SOURCE_DIR" ]]; then
  echo "Error: directory '$SOURCE_DIR' not found." >&2
  exit 1
fi

BASENAME="$(basename "$SOURCE_DIR")"
PARENT_DIR="$(dirname "$SOURCE_DIR")"
OUTPUT_ZIP_RAW="${2:-${PARENT_DIR}/${BASENAME}.zip}"
OUTPUT_ZIP="$(python3 -c 'import os,sys; print(os.path.abspath(sys.argv[1]))' "$OUTPUT_ZIP_RAW")"

echo "1/4 Validating JSON files in ${SOURCE_DIR}..."
while IFS= read -r -d '' json_file; do
  python3 -m json.tool "$json_file" >/dev/null
done < <(find "$SOURCE_DIR" -name "*.json" -not -path "*/node_modules/*" -print0)

echo "2/4 Scanning for leaked secrets or raw .env files..."
if find "$SOURCE_DIR" -name ".env" -not -name ".env.example" | grep -q .; then
  echo "ABORT: Found raw .env file inside ${SOURCE_DIR}. Remove it before packaging." >&2
  exit 1
fi

if grep -rnE "(sk-[A-Za-z0-9]{20,}|ghp_[A-Za-z0-9]{20,}|rzp_live_|AIza[0-9A-Za-z_-]{35})" "$SOURCE_DIR" \
  --exclude-dir=node_modules --exclude-dir=.git --exclude-dir=.venv >/dev/null 2>&1; then
  echo "ABORT: Potential API key or secret detected in ${SOURCE_DIR}." >&2
  exit 1
fi

echo "3/4 Building deterministic ZIP archive: ${OUTPUT_ZIP}..."
rm -f "$OUTPUT_ZIP"
(
  cd "$PARENT_DIR"
  zip -rq -X "$OUTPUT_ZIP" "$BASENAME/" \
    -x "*/.git/*" "*/node_modules/*" "*/__pycache__/*" "*/.venv/*" "*/.DS_Store" "*/.env"
)

echo "4/4 Verifying archive integrity and metadata..."
unzip -tq "$OUTPUT_ZIP"

python3 - "$OUTPUT_ZIP" <<'PY'
import hashlib, os, sys
path = sys.argv[1]
size_kb = max(1, round(os.path.getsize(path) / 1024))
sha256 = hashlib.sha256(open(path, "rb").read()).hexdigest()
print(f"OK: {path}")
print(f"file_size_kb={size_kb}")
print(f"sha256={sha256}")
PY
