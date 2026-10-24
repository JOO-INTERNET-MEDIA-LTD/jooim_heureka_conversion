#!/usr/bin/env python3
"""Build the installation ZIP from a fixed runtime allowlist; no Git operations."""
from pathlib import Path
import hashlib
import re
import sys
import zipfile

ROOT = Path(__file__).resolve().parents[1]
NAME = 'jooim_heureka_conversion'
source = (ROOT / (NAME + '.php')).read_text()
version = re.search(r"\$this->version = '(\d+\.\d+\.\d+)';", source).group(1)
files = [ROOT / name for name in [NAME + '.php', 'config.xml', 'index.php', 'logo.png', 'README.md', 'LICENSE']]
for directory, extensions in [('classes', {'.php'}), ('translations', {'.json', '.xlf', '.php'}), ('views', {'.php', '.tpl', '.js', '.css', '.json'})]:
    files.extend(path for path in (ROOT / directory).rglob('*') if path.is_file() and path.suffix in extensions)
files.extend(ROOT.glob('README.*.md'))
assert len(files) == len(set(files)), 'Duplicate package member'
output = ROOT / 'dist' / ('audit-candidate' if '--candidate' in sys.argv else '')
output.mkdir(parents=True, exist_ok=True)
archive = output / f'{NAME}-{version}.zip'
with zipfile.ZipFile(archive, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as package:
    for path in sorted(files):
        assert not path.is_symlink(), 'Symlinks must not enter the package'
        relative = path.relative_to(ROOT)
        entry = zipfile.ZipInfo(f'{NAME}/{relative.as_posix()}', date_time=(2026, 1, 1, 0, 0, 0))
        entry.compress_type = zipfile.ZIP_DEFLATED
        entry.external_attr = 0o100644 << 16
        package.writestr(entry, path.read_bytes())
checksum = hashlib.sha256(archive.read_bytes()).hexdigest()
archive.with_suffix(archive.suffix + '.sha256').write_text(f'{checksum}  {archive.name}\n')
print(f'Built {archive.name}: {len(files)} files; SHA-256 {checksum}')
