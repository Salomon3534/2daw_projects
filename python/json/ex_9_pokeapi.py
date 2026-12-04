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

    pkmn_data = []

    for pkmn in pkmn_json_data["results"]:
        pkmn_data.append(pkmn["name"])

    print("\nPokemon data retrieved:")
    print(f"Total: {pkmn_json_data['count']}\n")

    for i in range(len(pkmn_data)):
        print(f"{i + 1}. {pkmn_data[i]}")
else:
    print(f"Error: status {status}")