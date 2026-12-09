import json
import urllib.request
import urllib.error

API_URL = "http://localhost/chandu_nexus/api/items.php"

try:
    count = int(input("How many items do you want to add? "))
    if count < 1:
        raise ValueError("Please enter a number greater than zero.")
    names = []
    for index in range(count):
        name = input(f"Enter item name {index + 1}: ").strip()
        if not name:
            raise ValueError("Item names cannot be empty.")
        if len(name) > 120:
            raise ValueError("Each item name must be 120 characters or fewer.")
        names.append(name)

    items_tuple = tuple(names)
    print("\nYour tuple:", items_tuple)

    saved = 0
    for name in items_tuple:
        payload = json.dumps({"action": "add", "item_name": name}).encode("utf-8")
        request = urllib.request.Request(
            API_URL, data=payload,
            headers={"Content-Type": "application/json"},
            method="POST"
        )
        try:
            with urllib.request.urlopen(request, timeout=15) as response:
                result = json.loads(response.read().decode("utf-8"))
                if result.get("success"):
                    saved += 1
                    print("Saved:", name)
                else:
                    print("Not saved:", name, result.get("message", "Unknown error"))
        except urllib.error.HTTPError as error:
            print("API error for", name, ":", error.read().decode("utf-8", errors="replace"))

    print(f"\nFinished: {saved}/{len(items_tuple)} items saved.")
    print("Open http://localhost/chandu_nexus/ to view your dashboard.")
except ValueError as error:
    print("Input error:", error)
except urllib.error.URLError as error:
    print("Could not reach PHP API. Start Apache in XAMPP and check the project folder.", error)
