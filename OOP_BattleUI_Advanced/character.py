# character.py
from abc import ABC, abstractmethod


class Character(ABC):
    def __init__(self, name: str, health: int, attack_power: int):
        # Encapsulation: ทำเป็น private
        self.__name = name
        self.__health = health
        self.__attack_power = attack_power

    # ---------- Getter / Setter ----------
    @property
    def name(self) -> str:
        return self.__name

    @property
    def health(self) -> int:
        return self.__health

    @health.setter
    def health(self, value: int):
        # กันไม่ให้ติดลบ
        self.__health = max(0, value)

    @property
    def attack_power(self) -> int:
        return self.__attack_power

    @attack_power.setter
    def attack_power(self, value: int):
        self.__attack_power = max(0, value)

    # ---------- Behavior ----------
    def take_damage(self, damage: int):
        self.health = self.health - damage

    def is_alive(self) -> bool:
        return self.health > 0

    @abstractmethod
    def attack(self, target: "Character") -> str:
        """คืนค่าเป็นข้อความ เพื่อให้ UI เอาไปแสดง"""
        pass
