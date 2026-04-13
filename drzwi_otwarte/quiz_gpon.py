import tkinter as tk
from tkinter import messagebox

class GPONQuizApp:
    def __init__(self, root):
        self.root = root
        self.root.title("Quiz: Od Muzeum do Przyszłości - Sieci GPON")
        self.root.geometry("600x400")
        self.root.configure(bg="#2c3e50")

        self.questions = [
            {
                "question": "Co oznacza skrót GPON?",
                "options": ["Gigabit Passive Optical Network", "General Purpose Open Network", "Global Ping Oriented Node"],
                "answer": 0
            },
            {
                "question": "W jaki sposób przesyłane są dane w kablu światłowodowym?",
                "options": ["Przez fale radiowe", "Za pomocą impulsów świetlnych", "Przez sygnał elektryczny"],
                "answer": 1
            },
            {
                "question": "Urządzenie końcowe w domu klienta to:",
                "options": ["Router WiFi", "OLT", "ONU (Ont)"],
                "answer": 2
            }
        ]

        self.current_question_index = 0
        self.score = 0

        self.question_label = tk.Label(root, text="", font=("Arial", 16, "bold"), bg="#2c3e50", fg="white", wraplength=500)
        self.question_label.pack(pady=30)

        self.option_buttons = []
        for i in range(3):
            btn = tk.Button(root, text="", font=("Arial", 12), bg="#ecf0f1", fg="#2c3e50", width=40, height=2,
                            command=lambda idx=i: self.check_answer(idx))
            btn.pack(pady=10)
            self.option_buttons.append(btn)

        self.load_question()

    def load_question(self):
        if self.current_question_index < len(self.questions):
            q_data = self.questions[self.current_question_index]
            self.question_label.config(text=q_data["question"])
            for i, option in enumerate(q_data["options"]):
                self.option_buttons[i].config(text=option)
            self.root.configure(bg="#2c3e50")
            self.question_label.config(bg="#2c3e50")
        else:
            self.show_results()

    def check_answer(self, selected_index):
        correct_index = self.questions[self.current_question_index]["answer"]
        if selected_index == correct_index:
            self.score += 1
            self.flash_screen("green")
        else:
            self.flash_screen("red")

        self.current_question_index += 1
        self.root.after(1000, self.load_question)

    def flash_screen(self, color):
        self.root.configure(bg=color)
        self.question_label.config(bg=color)

    def show_results(self):
        for btn in self.option_buttons:
            btn.destroy()

        self.question_label.config(text=f"Koniec Quizu!\nTwój wynik: {self.score} / {len(self.questions)}\n\nDobra robota, przyszły Inżynierze!", bg="#2c3e50")
        self.root.configure(bg="#2c3e50")

if __name__ == "__main__":
    root = tk.Tk()
    app = GPONQuizApp(root)
    root.mainloop()
