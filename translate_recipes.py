import json, urllib.request, urllib.parse, time, os

with open('scratch_recipes.json', 'r', encoding='utf-8') as f:
    recipes = json.load(f)

def translate(text, target):
    if not text or not text.strip():
        return text
    url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=' + target + '&dt=t&q=' + urllib.parse.quote(text)
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'})
    for attempt in range(3):
        try:
            with urllib.request.urlopen(req, timeout=10) as response:
                res = json.loads(response.read().decode('utf-8'))
                return ''.join([p[0] for p in res[0] if p and p[0]])
        except Exception as e:
            time.sleep(1)
    return text

translations = {}

for r in recipes:
    slug = r['slug']
    title = r['title']
    desc = r['description']
    ingredients = json.loads(r['ingredients']) if isinstance(r['ingredients'], str) else r['ingredients']
    steps = json.loads(r['steps']) if isinstance(r['steps'], str) else r['steps']
    
    print(f"Translating {slug}...")
    translations[slug] = {
        'title': {
            'en': title,
            'hi': translate(title, 'hi'),
            'gu': translate(title, 'gu')
        },
        'description': {
            'en': desc,
            'hi': translate(desc, 'hi'),
            'gu': translate(desc, 'gu')
        },
        'ingredients': {
            'en': ingredients,
            'hi': [translate(ing, 'hi') for ing in ingredients],
            'gu': [translate(ing, 'gu') for ing in ingredients]
        },
        'steps': {
            'en': steps,
            'hi': [translate(st, 'hi') for st in steps],
            'gu': [translate(st, 'gu') for st in steps]
        }
    }
    time.sleep(0.5)

with open('recipe_translations.json', 'w', encoding='utf-8') as f:
    json.dump(translations, f, ensure_ascii=False, indent=2)

print("Done! Saved to recipe_translations.json")
