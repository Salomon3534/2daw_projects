import json
import urllib.request

URL = "https://pokeapi.co/api/v2/pokemon?limit=20"

req = urllib.request.Request(
    URL,
    headers={"User-Agent": "Mozilla/5.0 (Python PokeAPI Client)"},
)

with urllib.request.urlopen(req) as response:
    status = response.status
    raw = response.read().decode("utf-8")

if status == 200:
    pkmn_json_data = json.loads(raw)
    pkmn_json_data = pkmn_json_data["results"]

    with open("pkmn_list.json", "w") as pdata:
        json.dump(pkmn_json_data, pdata, indent=10)

   
else:
    print(f"Error: status {status}")