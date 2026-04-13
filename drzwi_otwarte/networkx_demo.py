import networkx as nx
import matplotlib.pyplot as plt
import matplotlib.animation as animation

# Definicja sieci GPON
G = nx.DiGraph()

# Węzły sieci
G.add_node("OLT", pos=(0, 5), color='blue', size=800, label='OLT (Centrala)')
G.add_node("Splitter 1", pos=(3, 7), color='orange', size=500, label='Splitter 1:4')
G.add_node("Splitter 2", pos=(3, 3), color='orange', size=500, label='Splitter 1:4')

# Klienci domowi (ONU)
for i in range(1, 5):
    G.add_node(f"ONU_{i}", pos=(6, 8.5 - i), color='green', size=400, label=f'Dom {i}')
    G.add_edge("Splitter 1", f"ONU_{i}")

for i in range(5, 9):
    G.add_node(f"ONU_{i}", pos=(6, 4.5 - (i - 4)), color='green', size=400, label=f'Dom {i}')
    G.add_edge("Splitter 2", f"ONU_{i}")

# Kable światłowodowe (połączenia)
G.add_edge("OLT", "Splitter 1")
G.add_edge("OLT", "Splitter 2")

pos = nx.get_node_attributes(G, 'pos')
colors = [G.nodes[n]['color'] for n in G.nodes]
sizes = [G.nodes[n]['size'] for n in G.nodes]
labels = {n: G.nodes[n]['label'] for n in G.nodes}

fig, ax = plt.subplots(figsize=(10, 6))

def update(num):
    ax.clear()
    ax.set_title("Symulacja sieci GPON - Przepływ światła", fontsize=16)

    # Rysowanie struktury
    nx.draw(G, pos, with_labels=True, labels=labels, node_color=colors, node_size=sizes, font_size=9, font_color='white', font_weight='bold', edge_color='gray', ax=ax)

    # Symulacja wysyłania pakietów
    if num % 3 == 0:
        # Pakiety z OLT do Splitterów
        nx.draw_networkx_nodes(G, pos, nodelist=["Splitter 1", "Splitter 2"], node_color='yellow', node_size=600, ax=ax)
    elif num % 3 == 1:
        # Pakiety ze Splitterów do ONU
        nx.draw_networkx_nodes(G, pos, nodelist=[f"ONU_{i}" for i in range(1, 9)], node_color='lightgreen', node_size=500, ax=ax)
    else:
        # Powrót do normalnego stanu
        nx.draw_networkx_nodes(G, pos, nodelist=["OLT"], node_color='cyan', node_size=900, ax=ax)

ani = animation.FuncAnimation(fig, update, frames=30, interval=800, repeat=True)
plt.show()
