import json
import urllib.request

URL = "https://api.thecatapi.com/v1/images/search"
HEADERS = {"User-Agent": "Mozilla/5.0 (Python CatAPI Client)"}
JSON_FILE = "gato.json"
IMAGE_FILE = "gato.jpg"

request = urllib.request.Request(URL, headers=HEADERS)

with urllib.request.urlopen(request) as response:
    status = response.status
    raw_text = response.read().decode("utf-8")

if status == 200:
    cat_json_data = json.loads(raw_text)
    cat_data = cat_json_data[0]

    cat_id = cat_data["id"]
    cat_url = cat_data["url"]
    cat_width = cat_data["width"]
    cat_height = cat_data["height"]

    print("\nCat data retrieved:")
    print(f"ID: {cat_id}")
    print(f"URL: {cat_url}")
    print(f"Tamaño: {cat_width}x{cat_height}\n")

    with open(JSON_FILE, "w", encoding="utf-8") as json_file:
        json.dump(cat_json_data, json_file, indent=4)

    image_request = urllib.request.Request(cat_url, headers=HEADERS)

    with urllib.request.urlopen(image_request) as image_response:
        image_status = image_response.status
        image_bytes = image_response.read()

    if image_status == 200:
        with open(IMAGE_FILE, "wb") as image_file:
            image_file.write(image_bytes)

        print(f"Image saved to {IMAGE_FILE}")

    else:
        print(f"Error downloading image: status {image_status}")
else:
    print(f"Error: status {status}")