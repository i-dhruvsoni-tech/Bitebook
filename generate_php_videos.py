import json

with open('multilingual_verified_videos.json', 'r', encoding='utf-8') as f:
    data = json.load(f)

lines = ["$GLOBALS['RECIPE_MULTILINGUAL_VIDEOS'] = ["]
for slug, langs in data.items():
    lines.append(f"    '{slug}' => [")
    for lang in ['en', 'hi', 'gu']:
        if lang in langs:
            lines.append(f"        '{lang}' => '{langs[lang]}',")
    lines.append("    ],")
lines.append("];")

with open('multilingual_videos_array.php', 'w', encoding='utf-8') as f:
    f.write('\n'.join(lines))

print("PHP code generated in multilingual_videos_array.php")
