# ui_main.py
import tkinter as tk
from tkinter import messagebox
from typing import Optional, List
import os

from battle_core import BattleCore, BattleResult

ASSETS_DIR = os.path.join(os.path.dirname(__file__), "assets")


class BattleUI:
    def __init__(self, root: tk.Tk):
        self.root = root
        self.root.title("Turn-Based Battle Game (OOP) - Battle Screen")
        self.root.geometry("900x650")
        self.root.configure(bg="#050816")  # โทนเกมมิ่งเข้ม ๆ

        self.core: Optional[BattleCore] = None

        # เก็บเฟรมของ GIF + index
        self.player_frames: List[tk.PhotoImage] = []
        self.enemy_frames: List[tk.PhotoImage] = []
        self.player_frame_index = 0
        self.enemy_frame_index = 0

        # ===== Title Bar =====
        title_bar = tk.Frame(self.root, bg="#0f172a", height=50)
        title_bar.pack(fill="x", side="top")

        title_label = tk.Label(
            title_bar,
            text="⚔️ TURN-BASED BATTLE ⚔️",
            font=("Segoe UI", 20, "bold"),
            bg="#0f172a",
            fg="#e5e7eb",
        )
        title_label.pack(pady=5)

        # ===== Top Controls (เลือกตัวละคร / ศัตรู) =====
        control_bar = tk.Frame(self.root, bg="#020617", height=60)
        control_bar.pack(fill="x", side="top")

        # Player name
        tk.Label(
            control_bar,
            text="ชื่อตัวละคร:",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        ).grid(row=0, column=0, padx=8, pady=8, sticky="w")

        self.entry_name = tk.Entry(control_bar, width=18, font=("Segoe UI", 10))
        self.entry_name.grid(row=0, column=1, padx=4, pady=8)

        # Player role select
        tk.Label(
            control_bar,
            text="สายตัวละคร:",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        ).grid(row=0, column=2, padx=8, pady=8, sticky="w")

        self.player_role_var = tk.StringVar(value="Warrior")
        role_frame = tk.Frame(control_bar, bg="#020617")
        role_frame.grid(row=0, column=3, padx=4, pady=8)

        self.role_buttons = {}
        for i, (role, emoji) in enumerate(
            [("Warrior", "🛡️"), ("Mage", "✨"), ("Rogue", "🗡️")]
        ):
            btn = tk.Button(
                role_frame,
                text=f"{emoji} {role}",
                font=("Segoe UI", 9, "bold"),
                relief="ridge",
                bd=2,
                bg="#111827",
                fg="#e5e7eb",
                activebackground="#4b5563",
                activeforeground="#ffffff",
                command=lambda r=role: self.select_role(r),
            )
            btn.grid(row=0, column=i, padx=3)
            self.role_buttons[role] = btn

        self.highlight_selected_role()

        # Enemy select
        tk.Label(
            control_bar,
            text="ศัตรู:",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        ).grid(row=0, column=4, padx=8, pady=8, sticky="w")

        self.enemy_type_var = tk.StringVar(value="goblin")
        enemy_frame = tk.Frame(control_bar, bg="#020617")
        enemy_frame.grid(row=0, column=5, padx=4, pady=8)

        self.enemy_buttons = {}
        for i, (etype, label) in enumerate(
            [("goblin", "🧌 Goblin"), ("orc", "💥 Orc"), ("boss", "🐉 Boss")]
        ):
            btn = tk.Button(
                enemy_frame,
                text=label,
                font=("Segoe UI", 9, "bold"),
                relief="ridge",
                bd=2,
                bg="#111827",
                fg="#e5e7eb",
                activebackground="#4b5563",
                activeforeground="#ffffff",
                command=lambda e=etype: self.select_enemy(e),
            )
            btn.grid(row=0, column=i, padx=3)
            self.enemy_buttons[etype] = btn

        self.highlight_selected_enemy()

        # Start Button
        self.btn_start = tk.Button(
            control_bar,
            text="▶ เริ่มเกม / รีเซ็ต",
            font=("Segoe UI", 10, "bold"),
            bg="#10b981",
            fg="#020617",
            activebackground="#059669",
            activeforeground="#ffffff",
            padx=12,
            pady=4,
            command=self.start_game,
        )
        self.btn_start.grid(row=0, column=6, padx=10)

        # ===== Battle Screen (จอเกม) =====
        battle_screen = tk.Frame(self.root, bg="#020617", bd=4, relief="ridge")
        battle_screen.pack(fill="both", expand=True, padx=12, pady=(8, 4))

        # แถบบนของจอเกม (สถานะ)
        status_bar = tk.Frame(battle_screen, bg="#020617")
        status_bar.pack(fill="x", side="top", pady=(0, 4))

        self.lbl_player_info = tk.Label(
            status_bar,
            text="PLAYER: -  | CLASS: -",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#a5b4fc",
        )
        self.lbl_player_info.pack(side="left", padx=6)

        self.lbl_enemy_info = tk.Label(
            status_bar,
            text="ENEMY: -",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#fca5a5",
        )
        self.lbl_enemy_info.pack(side="right", padx=6)

        # พื้นที่ตัวละคร + HP bar
        arena_frame = tk.Frame(battle_screen, bg="#020617")
        arena_frame.pack(fill="both", expand=True, pady=4)

        # Player panel (ซ้าย)
        player_panel = tk.Frame(arena_frame, bg="#020617")
        player_panel.pack(side="left", expand=True, fill="both", padx=10, pady=6)

        self.player_sprite_canvas = tk.Canvas(
            player_panel,
            width=220,
            height=220,
            bg="#050816",      # สีฉากหลัง (ให้ตัดกับ gif โปร่งใส)
            highlightthickness=2,
            highlightbackground="#1e293b",
        )
        self.player_sprite_canvas.pack(pady=4)
        self.player_sprite_image_id = self.player_sprite_canvas.create_image(
            110, 110, image=None
        )

        # HP Player
        self.player_hp_canvas = tk.Canvas(
            player_panel, width=260, height=18, bg="#020617", highlightthickness=0
        )
        self.player_hp_canvas.pack(pady=(4, 0))
        self.player_hp_bar = self.player_hp_canvas.create_rectangle(
            0, 0, 0, 18, fill="#22c55e"
        )
        self.lbl_player_hp = tk.Label(
            player_panel,
            text="HP: 0",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        )
        self.lbl_player_hp.pack()
        self.lbl_player_sp = tk.Label(
            player_panel,
            text="SP: 0",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        )
        self.lbl_player_sp.pack()

        # VS label ตรงกลาง
        vs_label = tk.Label(
            arena_frame,
            text="VS",
            font=("Segoe UI", 24, "bold"),
            bg="#020617",
            fg="#fbbf24",
        )
        vs_label.pack(side="left", padx=4)

        # Enemy panel (ขวา)
        enemy_panel = tk.Frame(arena_frame, bg="#020617")
        enemy_panel.pack(side="right", expand=True, fill="both", padx=10, pady=6)

        self.enemy_sprite_canvas = tk.Canvas(
            enemy_panel,
            width=220,
            height=220,
            bg="#050816",
            highlightthickness=2,
            highlightbackground="#1e293b",
        )
        self.enemy_sprite_canvas.pack(pady=4)
        self.enemy_sprite_image_id = self.enemy_sprite_canvas.create_image(
            110, 110, image=None
        )

        self.enemy_hp_canvas = tk.Canvas(
            enemy_panel, width=260, height=18, bg="#020617", highlightthickness=0
        )
        self.enemy_hp_canvas.pack(pady=(4, 0))
        self.enemy_hp_bar = self.enemy_hp_canvas.create_rectangle(
            0, 0, 0, 18, fill="#f97373"
        )
        self.lbl_enemy_hp = tk.Label(
            enemy_panel,
            text="HP: 0",
            font=("Segoe UI", 10),
            bg="#020617",
            fg="#e5e7eb",
        )
        self.lbl_enemy_hp.pack()

        # ===== Action bar =====
        action_bar = tk.Frame(self.root, bg="#020617", height=60)
        action_bar.pack(fill="x", side="top", padx=12, pady=(4, 2))

        self.btn_attack = tk.Button(
            action_bar,
            text="⚔️ โจมตี",
            font=("Segoe UI", 11, "bold"),
            width=14,
            bg="#2563eb",
            fg="#f9fafb",
            activebackground="#1d4ed8",
            activeforeground="#ffffff",
            command=self.on_attack,
        )
        self.btn_attack.grid(row=0, column=0, padx=6, pady=6)

        self.btn_skill = tk.Button(
            action_bar,
            text="✨ สกิลพิเศษ",
            font=("Segoe UI", 11, "bold"),
            width=14,
            bg="#7c3aed",
            fg="#f9fafb",
            activebackground="#6d28d9",
            activeforeground="#ffffff",
            command=self.on_skill,
        )
        self.btn_skill.grid(row=0, column=1, padx=6, pady=6)

        self.btn_heal = tk.Button(
            action_bar,
            text="💚 ฟื้นพลัง",
            font=("Segoe UI", 11, "bold"),
            width=14,
            bg="#16a34a",
            fg="#f9fafb",
            activebackground="#15803d",
            activeforeground="#ffffff",
            command=self.on_heal,
        )
        self.btn_heal.grid(row=0, column=2, padx=6, pady=6)

        self.btn_quit = tk.Button(
            action_bar,
            text="ออกเกม",
            font=("Segoe UI", 10),
            width=10,
            bg="#ef4444",
            fg="#f9fafb",
            activebackground="#b91c1c",
            activeforeground="#ffffff",
            command=self.root.quit,
        )
        self.btn_quit.grid(row=0, column=3, padx=10, pady=6)

        # ===== Battle Log (console) =====
        log_frame = tk.Frame(self.root, bg="#020617")
        log_frame.pack(fill="both", expand=False, padx=12, pady=(2, 8))

        tk.Label(
            log_frame,
            text="Battle Log",
            font=("Segoe UI", 11, "bold"),
            bg="#020617",
            fg="#e5e7eb",
        ).pack(anchor="w", padx=4)

        self.text_log = tk.Text(
            log_frame,
            height=8,
            bg="#020617",
            fg="#e5e7eb",
            insertbackground="#e5e7eb",
            font=("Consolas", 10),
        )
        self.text_log.pack(fill="both", expand=True, padx=4, pady=4)
        self.text_log.config(state="disabled")

        # เริ่มต้นปิดปุ่ม action
        self.set_action_buttons_state("disabled")

    # ---------- เลือก role / enemy ----------
    def select_role(self, role: str):
        self.player_role_var.set(role)
        self.highlight_selected_role()

    def highlight_selected_role(self):
        for role, btn in self.role_buttons.items():
            if role == self.player_role_var.get():
                btn.config(bg="#4b5563")
            else:
                btn.config(bg="#111827")

    def select_enemy(self, etype: str):
        self.enemy_type_var.set(etype)
        self.highlight_selected_enemy()

    def highlight_selected_enemy(self):
        for etype, btn in self.enemy_buttons.items():
            if etype == self.enemy_type_var.get():
                btn.config(bg="#4b5563")
            else:
                btn.config(bg="#111827")

    # ---------- Utils UI ----------
    def set_action_buttons_state(self, state: str):
        self.btn_attack.config(state=state)
        self.btn_skill.config(state=state)
        self.btn_heal.config(state=state)

    def append_log(self, message: str):
        self.text_log.config(state="normal")
        self.text_log.insert(tk.END, message + "\n")
        self.text_log.see(tk.END)
        self.text_log.config(state="disabled")

    def clear_log(self):
        self.text_log.config(state="normal")
        self.text_log.delete("1.0", tk.END)
        self.text_log.config(state="disabled")

    # ---------- โหลด GIF (เฟรม) ----------
    def load_gif_frames(self, path: str) -> List[tk.PhotoImage]:
        frames = []
        if not os.path.exists(path):
            return frames
        idx = 0
        while True:
            try:
                frame = tk.PhotoImage(file=path, format=f"gif -index {idx}")
            except tk.TclError:
                break
            frames.append(frame)
            idx += 1
        return frames

    def load_player_sprite(self, role: str):
        filename = {
            "Warrior": "player_warrior.gif",
            "Mage": "player_mage.gif",
            "Rogue": "player_rogue.gif",
        }.get(role, "player_warrior.gif")
        path = os.path.join(ASSETS_DIR, filename)

        self.player_frames = self.load_gif_frames(path)
        self.player_frame_index = 0

        # แสดงเฟรมแรกเป็น idle (ไม่ขยับ)
        if self.player_frames:
            self.player_sprite_canvas.itemconfig(
                self.player_sprite_image_id, image=self.player_frames[0]
            )

    def load_enemy_sprite(self, enemy_type: str):
        filename = {
            "goblin": "enemy_goblin.gif",
            "orc": "enemy_orc.gif",
            "boss": "enemy_boss.gif",
        }.get(enemy_type, "enemy_goblin.gif")
        path = os.path.join(ASSETS_DIR, filename)

        self.enemy_frames = self.load_gif_frames(path)
        self.enemy_frame_index = 0

        if self.enemy_frames:
            self.enemy_sprite_canvas.itemconfig(
                self.enemy_sprite_image_id, image=self.enemy_frames[0]
            )

    # ---------- เล่นอนิเมชันสั้น ๆ ตอนโจมตี ----------
    def play_sprite_animation(self, target: str, cycles: int = 1, delay: int = 80):
        """
        target: 'player' หรือ 'enemy'
        cycles: จะให้วนกี่รอบ แล้วกลับไปเฟรมแรก
        """
        if target == "player":
            frames = self.player_frames
            canvas = self.player_sprite_canvas
            image_id = self.player_sprite_image_id
        else:
            frames = self.enemy_frames
            canvas = self.enemy_sprite_canvas
            image_id = self.enemy_sprite_image_id

        if not frames:
            return

        total_frames = len(frames) * cycles

        def _step(i):
            if i >= total_frames:
                # จบแล้วกลับไป idle (เฟรมแรก)
                canvas.itemconfig(image_id, image=frames[0])
                return
            frame = frames[i % len(frames)]
            canvas.itemconfig(image_id, image=frame)
            self.root.after(delay, _step, i + 1)

        _step(0)

    # ---------- HP Bar & Effect ----------
    def update_hp_bars(self, animate_target: Optional[str] = None):
        if self.core is None:
            return
        p = self.core.player
        e = self.core.enemy

        # max HP คร่าว ๆ
        if p.role == "Mage":
            player_max = 80
        elif p.role == "Rogue":
            player_max = 90
        else:
            player_max = 120

        if e.name == "Goblin":
            enemy_max = 70
        elif e.name == "Orc Warrior":
            enemy_max = 100
        else:
            enemy_max = 160

        pw = int((p.health / player_max) * 260) if player_max > 0 else 0
        self.player_hp_canvas.coords(self.player_hp_bar, 0, 0, max(0, pw), 18)

        ew = int((e.health / enemy_max) * 260) if enemy_max > 0 else 0
        self.enemy_hp_canvas.coords(self.enemy_hp_bar, 0, 0, max(0, ew), 18)

        self.lbl_player_hp.config(text=f"HP: {p.health}/{player_max}")
        self.lbl_player_sp.config(text=f"SP: {p.special_points}")
        self.lbl_enemy_hp.config(text=f"HP: {e.health}/{enemy_max}")

        if animate_target == "player":
            self.flash_widget(self.player_hp_canvas)
        elif animate_target == "enemy":
            self.flash_widget(self.enemy_hp_canvas)

    def flash_widget(self, widget: tk.Widget, times: int = 4, interval: int = 80):
        original_bg = widget.cget("bg")

        def _flash(count):
            if count <= 0:
                widget.config(bg=original_bg)
                return
            widget.config(bg="#7f1d1d" if count % 2 == 0 else original_bg)
            self.root.after(interval, _flash, count - 1)

        _flash(times)

    # ---------- Game control ----------
    def start_game(self):
        name = self.entry_name.get().strip()
        if not name:
            messagebox.showwarning("แจ้งเตือน", "กรุณากรอกชื่อตัวละครก่อน")
            return

        player_role = self.player_role_var.get()
        enemy_type = self.enemy_type_var.get()

        self.core = BattleCore(
            player_name=name,
            player_role=player_role,
            enemy_type=enemy_type,
        )

        self.clear_log()
        self.append_log("=== เริ่มการต่อสู้แบบเทิร์นเบส ===")
        self.append_log(self.core.get_status_text())

        p = self.core.player
        e = self.core.enemy

        self.lbl_player_info.config(
            text=f"PLAYER: {p.name}  | CLASS: {p.role}"
        )
        self.lbl_enemy_info.config(
            text=f"ENEMY: {e.name}"
        )

        # โหลด sprite ตาม role / enemy, แสดงเฟรมแรก (idle)
        self.load_player_sprite(player_role)
        self.load_enemy_sprite(enemy_type)

        self.update_hp_bars()
        self.set_action_buttons_state("normal")

    def check_battle_end(self, result: str):
        if result == BattleResult.ONGOING:
            return

        self.update_hp_bars()

        if result == BattleResult.PLAYER_WIN:
            self.append_log("🎉 ผู้เล่นชนะ! คุณโค่นศัตรูได้สำเร็จ")
            messagebox.showinfo("ผลการต่อสู้", "ผู้เล่นชนะ!")
        elif result == BattleResult.ENEMY_WIN:
            self.append_log("💀 ผู้เล่นแพ้... ศัตรูยังยืนอยู่")
            messagebox.showinfo("ผลการต่อสู้", "ผู้เล่นแพ้...")
        elif result == BattleResult.DRAW:
            self.append_log("⚔️ ทั้งสองฝ่ายร่วงลงพร้อมกัน เป็นการต่อสู้ที่ดุเดือด!")
            messagebox.showinfo("ผลการต่อสู้", "เสมอกัน")

        self.set_action_buttons_state("disabled")

    # ---------- Actions ----------
    def on_attack(self):
        if self.core is None:
            return
        logs, result = self.core.player_attack()
        for line in logs:
            self.append_log(line)

        # player โจมตีแน่นอน → เล่นอนิเมชันด้าน player
        self.play_sprite_animation("player", cycles=1)

        # ถ้ามี log ศัตรูสวน (บรรทัด 2) → เล่นอนิเมชันด้าน enemy ด้วย
        if len(logs) >= 2:
            self.play_sprite_animation("enemy", cycles=1)

        animate_target = None
        if logs:
            last = logs[-1]
            if self.core.player.name in last:
                animate_target = "player"
            elif self.core.enemy.name in last:
                animate_target = "enemy"

        self.append_log(self.core.get_status_text())
        self.update_hp_bars(animate_target=animate_target)
        self.check_battle_end(result)

    def on_skill(self):
        if self.core is None:
            return
        logs, result = self.core.player_use_skill()
        for line in logs:
            self.append_log(line)

        # ใช้สกิล → เน้น player anim มากหน่อย
        self.play_sprite_animation("player", cycles=2)
        if len(logs) >= 2:
            self.play_sprite_animation("enemy", cycles=1)

        animate_target = None
        if logs:
            last = logs[-1]
            if self.core.player.name in last:
                animate_target = "player"
            elif self.core.enemy.name in last:
                animate_target = "enemy"

        self.append_log(self.core.get_status_text())
        self.update_hp_bars(animate_target=animate_target)
        self.check_battle_end(result)

    def on_heal(self):
        if self.core is None:
            return
        logs, result = self.core.player_heal()
        for line in logs:
            self.append_log(line)

        # ฟื้น → อนิเมชัน player เบา ๆ, ศัตรูสวนก็ด้าน enemy
        self.play_sprite_animation("player", cycles=1)
        if len(logs) >= 2:
            self.play_sprite_animation("enemy", cycles=1)

        animate_target = None
        if logs:
            last = logs[-1]
            if self.core.player.name in last:
                animate_target = "player"
            elif self.core.enemy.name in last:
                animate_target = "enemy"

        self.append_log(self.core.get_status_text())
        self.update_hp_bars(animate_target=animate_target)
        self.check_battle_end(result)


def main():
    root = tk.Tk()
    app = BattleUI(root)
    root.mainloop()


if __name__ == "__main__":
    main()
