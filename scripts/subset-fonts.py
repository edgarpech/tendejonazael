"""Recorta las fuentes de Font Awesome a los iconos que usa el sitio.

Se ejecuta en la computadora de desarrollo (el servidor no necesita Python)
cuando se agrega un icono nuevo:

    npm run fa:subset
    python scripts/subset-fonts.py
    npm run build

Requiere: pip install fonttools brotli
"""
import hashlib
import io
import json
import re
from pathlib import Path

from fontTools import subset
from fontTools.ttLib import TTFont

ROOT = Path(__file__).resolve().parent.parent
BASE = ROOT / "public/vendor/font-awesome"
OUT = BASE / "webfonts/subset"
FONTS = ("fa-solid-900", "fa-brands-400", "fa-regular-400")


def codepoints():
    """Caracteres declarados en content:"..." en el CSS recortado y en los estilos propios."""
    sources = [BASE / "css/subset.min.css", *sorted((ROOT / "resources/css").glob("*.css"))]
    found = set()
    for path in sources:
        css = path.read_text(encoding="utf-8")
        for value in re.findall(r'content:\s*"((?:\\.|[^"\\])*)"', css):
            for hexa, escaped, plain in re.findall(r"\\([0-9a-fA-F]{1,6}) ?|\\(.)|(.)", value):
                found.add(int(hexa, 16) if hexa else ord(escaped or plain))
    return found


def main():
    wanted = codepoints()
    OUT.mkdir(parents=True, exist_ok=True)
    files = {}
    for name in FONTS:
        source = BASE / f"webfonts/{name}.woff2"
        font = TTFont(source, recalcTimestamp=False)
        options = subset.Options(flavor="woff2", layout_features=["*"])
        subsetter = subset.Subsetter(options)
        subsetter.populate(unicodes=wanted)
        subsetter.subset(font)
        font.flavor = "woff2"
        buffer = io.BytesIO()
        font.save(buffer)
        data = buffer.getvalue()
        # El nombre cambia con el contenido para que el navegador no use una copia vieja.
        target = f"{name}.{hashlib.sha1(data).hexdigest()[:8]}.woff2"
        for old in OUT.glob(f"{name}.*.woff2"):
            old.unlink()
        (OUT / target).write_bytes(data)
        files[name] = target
        print(f"{name}: {source.stat().st_size} -> {len(data)} bytes")

    manifest = {"codepoints": sorted(wanted), "files": files}
    (OUT / "manifest.json").write_text(json.dumps(manifest, indent=1) + "\n", encoding="utf-8")
    print(f"{len(wanted)} caracteres incluidos.")


if __name__ == "__main__":
    main()
