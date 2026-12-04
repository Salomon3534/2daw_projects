import json
import urllib.request

pkmn_data = ""
URL = "https://pokeapi.co/api/v2/pokemon/necrozma"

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
    
    pkmn_data.append(pkmn_json_data["name"].capitalize())

    for i in range(6):
        stat_entry = pkmn_json_data["stats"][i]
        pkmn_data.append((stat_entry["stat"]["name"] + ": " + str(stat_entry["base_stat"])).capitalize())


    print("\nPokemon data retrieved:")
    for i in range(len(pkmn_data)) :
        print(pkmn_data[i] + "\n")
    
    else:
        print(f"Error: status {status}")