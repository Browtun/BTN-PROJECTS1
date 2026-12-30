# enemy.py
import random
from character import Character


class Enemy(Character):
    def __init__(self, name: str, health: int, attack_power: int):
        super().__init__(name, health, attack_power)

    def attack(self, target: Character) -> str:
        damage = self.attack_power
        target.take_damage(damage)
        return f"{self.name} โจมตีใส่ {target.name} ทำดาเมจ {damage}"


class Goblin(Enemy):
    def __init__(self):
        super().__init__("Goblin", health=70, attack_power=13)

    def attack(self, target: Character) -> str:
        multiplier = random.uniform(0.8, 1.2)
        damage = int(self.attack_power * multiplier)
        target.take_damage(damage)
        return f"{self.name} แทงมีดสกปรกใส่ {target.name} ทำดาเมจ {damage}"


class Orc(Enemy):
    def __init__(self):
        super().__init__("Orc Warrior", health=100, attack_power=18)

    def attack(self, target: Character) -> str:
        multiplier = random.uniform(0.9, 1.3)
        damage = int(self.attack_power * multiplier)
        target.take_damage(damage)
        return f"{self.name} ฟาดขวานใส่ {target.name} ทำดาเมจ {damage}"


class Boss(Enemy):
    def __init__(self):
        super().__init__("Boss Dragon", health=160, attack_power=24)

    def attack(self, target: Character) -> str:
        crit_chance = 0.3
        if random.random() < crit_chance:
            damage = int(self.attack_power * 2.2)
            target.take_damage(damage)
            return (
                f"🔥 {self.name} ปล่อยลมหายใจมังกรใส่ {target.name}! "
                f"คริติคอล ทำดาเมจ {damage}"
            )
        else:
            damage = self.attack_power
            target.take_damage(damage)
            return f"{self.name} ฟาดหางใส่ {target.name} ทำดาเมจ {damage}"
