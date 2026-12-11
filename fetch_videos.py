import urllib.request, re, json, urllib.parse

recipes = {
    'spongy-nylon-khaman-dhokla': {
        'en': 'nylon khaman dhokla recipe in english sanjeev kapoor',
        'hi': 'नायलॉन खमन ढोकला रेसिपी हिंदी निशा मधुलिका',
        'gu': 'નાયલોન ખમણ ઢોકળા બનાવવાની રીત ગુજરાતી શીતલ કિચન'
    },
    'authentic-surti-gujarati-undhiyu': {
        'en': 'authentic surti undhiyu recipe in english tarla dalal',
        'hi': 'सूरती उंधियू रेसिपी हिंदी भरत किचन nisha madhulika',
        'gu': 'અસલ સુરતી ઊંધિયું બનાવવાની રીત શીતલ કિચન'
    },
    'soft-spiced-gujarati-methi-thepla': {
        'en': 'methi thepla recipe in english step by step home cooking show',
        'hi': 'मेथी थेपला रेसिपी हिंदी kabitas kitchen',
        'gu': 'પોચા મેથીના થેપલા બનાવવાની રીત ગુજરાતી શીતલ કિચન'
    },
    'kathiyawadi-sev-tameta-nu-shaak': {
        'en': 'kathiyawadi sev tameta nu shaak recipe english',
        'hi': 'सेव टमाटर की सब्जी ढाबा स्टाइल हिंदी भरत किचन',
        'gu': 'કાઠિયાવાડી સેવ ટામેટા નું શાક બનાવવાની રીત શીતલ કિચન'
    },
    'sweet-tangy-gujarati-dal-dhokli': {
        'en': 'gujarati dal dhokli recipe in english sanjeev kapoor',
        'hi': 'गुजराती दाल ढोकली रेसिपी हिंदी निशा मधुलिका',
        'gu': 'ખાટી મીઠી ગુજરાતી દાળ ઢોકળી બનાવવાની રીત શીતલ કિચન'
    },
    'traditional-baked-gujarati-handvo': {
        'en': 'gujarati handvo recipe in english tarla dalal',
        'hi': 'गुजराती हांडवो रेसिपी हिंदी निशा मधुलिका',
        'gu': 'મિક્સ દાળનો ગુજરાતી હાંડવો બનાવવાની રીત શીતલ કિચન'
    },
    'vaghareli-moong-khichdi-with-gujarati-kadhi': {
        'en': 'gujarati vaghareli khichdi and kadhi recipe english',
        'hi': 'गुजराती कढ़ी और खिचड़ी रेसिपी हिंदी रणवीर ब्रार',
        'gu': 'વઘારેલી ખીચડી અને ગુજરાતી કઢી બનાવવાની રીત શીતલ કિચન'
    },
    'crispy-fafda-saffron-jalebi-combo': {
        'en': 'rNQiKUo98x0',
        'hi': 'gNWW_46qJFA',
        'gu': 'DXBMFUwcvVw'
    },
    'royal-kesar-pista-shrikhand-with-puffed-puris': {
        'en': 'kesar pista shrikhand puri recipe in english home cooking show',
        'hi': 'केसर पिस्ता श्रीखंड और पूरी रेसिपी हिंदी निशा मधुलिका',
        'gu': 'કેસર પિસ્તા શ્રીખંડ અને પૂરી બનાવવાની રીત ગુજરાતી'
    },
    'gujarati-patra-steamed-crisped-alu-vadi': {
        'en': 'gujarati patra recipe in english colocasia leaves',
        'hi': 'अरबी के पत्तों के पतौड़ पात्रा रेसिपी हिंदी भरत किचन',
        'gu': 'ગુજરાતી પાત્રા બનાવવાની રીત શીતલ કિચન'
    },
    'momo': {
        'en': 'veg momos recipe and red chutney in english kabitas kitchen',
        'hi': 'बाजार जैसे वेज मोमोज और लाल तीखी चटनी रेसिपी हिंदी भरत किचन',
        'gu': 'વેજ મોમોસ બનાવવાની રીત ગુજરાતી'
    }
}

final_vids = {}

for slug, langs in recipes.items():
    final_vids[slug] = {}
    for lang, val in langs.items():
        if len(val) == 11 and ' ' not in val:
            final_vids[slug][lang] = 'https://www.youtube.com/watch?v=' + val
            print(f"{slug} [{lang}] => {val}")
            continue

        search_url = 'https://www.youtube.com/results?search_query=' + urllib.parse.quote(val)
        req = urllib.request.Request(search_url, headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'})
        found = False
        try:
            with urllib.request.urlopen(req, timeout=10) as resp:
                html = resp.read().decode('utf-8', errors='ignore')
                vids = re.findall(r'\/watch\?v=([a-zA-Z0-9_-]{11})', html)
                for v in vids:
                    try:
                        oembed = 'https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=' + v + '&format=json'
                        oreq = urllib.request.Request(oembed, headers={'User-Agent': 'Mozilla/5.0'})
                        with urllib.request.urlopen(oreq, timeout=5) as oresp:
                            data = json.loads(oresp.read().decode())
                            final_vids[slug][lang] = 'https://www.youtube.com/watch?v=' + v
                            t = data.get('title', '')
                            print(f"{slug} [{lang}] => {v} ({t[:30]})")
                            found = True
                            break
                    except Exception:
                        continue
        except Exception as e:
            print(f"{slug} [{lang}] error: {e}")

        if not found:
            final_vids[slug][lang] = 'https://www.youtube.com/watch?v=5N_TyyaWmYc'

with open('multilingual_verified_videos.json', 'w', encoding='utf-8') as f:
    json.dump(final_vids, f, indent=2, ensure_ascii=False)

print('ALL DONE!')
