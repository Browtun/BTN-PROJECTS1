# player.py
import random
from character import Character


class Player(Character):
    def __init__(self, name: str, role: str = "Warrior"):
        self.__role = role

        # ปรับค่าสเตตตามสายตัวละคร
        if role == "Mage":
            base_health = 80
            base_attack = 26
        elif role == "Rogue":
            base_health = 90
            base_attack = 22
        else:  # Warrior (default)
            base_health = 120
            base_attack = 18

        super().__init__(name, health=base_health, attack_power=base_attack)
        self.__special_points = 3  # ใช้สกิลได้ 3 ครั้ง

    @property
    def role(self) -> str:
        return self.__role

    @property
    def special_points(self) -> int:
        return self.__special_points

    @special_points.setter
    def special_points(self, value: int):
        self.__special_points = max(0, value)

    # โจมตีปกติ
    def attack(self, target: Character) -> str:
        damage = self.attack_power
        target.take_damage(damage)

        if self.role == "Mage":
            return f"{self.name} ร่ายเวทไฟใส่ {target.name} ทำดาเมจ {damage}"
        elif self.role == "Rogue":
            return f"{self.name} แทงมีดเงาใส่ {target.name} ทำดาเมจ {damage}"
        else:
            return f"{self.name} ฟันดาบใส่ {target.name} ทำดาเมจ {damage}"

    # สกิลพิเศษ
    def use_skill(self, target: Character) -> str:
        if self.special_points <= 0:
            return "❌ ใช้สกิลไม่ได้! SP ไม่พอ"

        self.special_points -= 1

        if self.role == "Mage":
            damage = int(self.attack_power * 2.0)
            target.take_damage(damage)
            return (
                f"✨ {self.name} ปล่อยเมกะเวทใส่ {target.name} ทำดาเมจ {damage} "
                f"(SP เหลือ {self.special_points})"
            )
        elif self.role == "Rogue":
            damage = int(self.attack_power * 1.8)
            target.take_damage(damage)
            return (
                f"🗡️ {self.name} ลอบแทงคริติคอลใส่ {target.name} ทำดาเมจ {damage} "
                f"(SP เหลือ {self.special_points})"
            )
        else:  # Warrior
            damage = int(self.attack_power * 1.8)
            target.take_damage(damage)
            return (
                f"💥 {self.name} ใช้สกิลหมัดหนักใส่ {target.name} ทำดาเมจ {damage} "
                f"(SP เหลือ {self.special_points})"
            )

    # ฟื้น HP
    def heal(self) -> str:
        if self.role == "Mage":
            heal_amount = random.randint(14, 24)
        else:
            heal_amount = random.randint(10, 20)

        self.health = self.health + heal_amount
        return f"{self.name} ฟื้นพลัง {heal_amount} หน่วย (HP ตอนนี้ {self.health})"
