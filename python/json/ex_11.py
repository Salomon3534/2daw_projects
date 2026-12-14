import json

FILE_PATH = "./assets/usuarios.json"


class User:
    def __init__(self, name, age, email, roles):
        self.name = name
        self.age = age
        self.email = email
        self.roles = roles

    def __str__(self):
        roles_text = ", ".join(self.roles)
        return f"{self.name} ({self.age}) - Roles: {roles_text}"


users = [
    User("Ana", 22, "ana@mail.com", ["admin", "editor"]),
    User("Luis", 30, "luis@mail.com", ["user"]),
    User("Marina", 27, "marina@mail.com", ["user", "editor"]),
]

users_as_dicts = []
for user in users:
    users_as_dicts.append(user.__dict__)

with open(FILE_PATH, "w", encoding="utf-8") as file:
    json.dump(users_as_dicts, file, indent=4)

with open(FILE_PATH, "r", encoding="utf-8") as file:
    loaded_users_data = json.load(file)

rebuilt_users = []
for user_data in loaded_users_data:
    rebuilt_user = User(
        name=user_data["name"],
        age=user_data["age"],
        email=user_data["email"],
        roles=user_data["roles"],
    )
    rebuilt_users.append(rebuilt_user)

print("\nUsers loaded from JSON:")
for index, user in enumerate(rebuilt_users):
    print(f"{index + 1}. {user}")