# battle_core.py
from typing import List, Tuple
from player import Player
from enemy import Enemy, Goblin, Orc, Boss


class BattleResult:
    ONGOING = "ongoing"
    PLAYER_WIN = "player_win"
    ENEMY_WIN = "enemy_win"
    DRAW = "draw"


class BattleCore:
    def __init__(self, player_name: str, player_role: str, enemy_type: str):
        self.player = Player(player_name, role=player_role)

        if enemy_type == "boss":
            self.enemy = Boss()
        elif enemy_type == "orc":
            self.enemy = Orc()
        else:
            self.enemy = Goblin()

    def get_status_text(self) -> str:
        return (
            f"ผู้เล่น: {self.player.name} ({self.player.role}) | "
            f"HP: {self.player.health} | SP: {self.player.special_points}\n"
            f"ศัตรู: {self.enemy.name} | HP: {self.enemy.health}\n"
        )

    def _check_result(self) -> str:
        p_alive = self.player.is_alive()
        e_alive = self.enemy.is_alive()

        if p_alive and not e_alive:
            return BattleResult.PLAYER_WIN
        elif not p_alive and e_alive:
            return BattleResult.ENEMY_WIN
        elif not p_alive and not e_alive:
            return BattleResult.DRAW
        else:
            return BattleResult.ONGOING

    def player_attack(self) -> Tuple[List[str], str]:
        logs = []
        logs.append(self.player.attack(self.enemy))
        result = self._check_result()
        if result == BattleResult.ONGOING:
            logs.append(self.enemy.attack(self.player))
            result = self._check_result()
        return logs, result

    def player_use_skill(self) -> Tuple[List[str], str]:
        logs = []
        logs.append(self.player.use_skill(self.enemy))
        result = self._check_result()

        if result == BattleResult.ONGOING and self.enemy.is_alive():
            logs.append(self.enemy.attack(self.player))
            result = self._check_result()
        return logs, result

    def player_heal(self) -> Tuple[List[str], str]:
        logs = []
        logs.append(self.player.heal())

        if self.enemy.is_alive():
            logs.append(self.enemy.attack(self.player))

        result = self._check_result()
        return logs, result
