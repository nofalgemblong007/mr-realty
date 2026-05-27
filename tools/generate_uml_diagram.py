#!/usr/bin/env python3
"""
UML Use Case Diagram Generator
Creates a professional black and white academic style UML diagram
"""

import matplotlib.pyplot as plt
import matplotlib.patches as mpatches
from matplotlib.patches import Ellipse, Rectangle, FancyBboxPatch, Arc
import numpy as np

# Set up the figure with white background
fig, ax = plt.subplots(1, 1, figsize=(16, 14))
fig.patch.set_facecolor('white')
ax.set_facecolor('white')

# Remove axes
ax.set_xlim(0, 100)
ax.set_ylim(0, 100)
ax.axis('off')

# Colors
BLACK = '#000000'
WHITE = '#ffffff'

# System boundary box (large rectangle)
system_box = FancyBboxPatch((5, 5), 90, 90, 
                             boxstyle="square,pad=0",
                             linewidth=2, 
                             edgecolor=BLACK,
                             facecolor='white')
ax.add_patch(system_box)

# Actor positions
admin_x = 2
marketing_x = 98
actor_y_start = 85

# Draw stick figure actor (Admin - left side)
def draw_actor(ax, x, y, label):
    # Head (circle)
    head = plt.Circle((x, y), 2, fill=False, edgecolor=BLACK, linewidth=1.5)
    ax.add_patch(head)
    
    # Body (vertical line)
    ax.plot([x, x], [y-2.5, y-9], color=BLACK, linewidth=1.5)
    
    # Arms (horizontal line)
    ax.plot([x-3, x+3], [y-5.5, y-5.5], color=BLACK, linewidth=1.5)
    
    # Legs (two diagonal lines)
    ax.plot([x-2.5, x], [y-13, y-9], color=BLACK, linewidth=1.5)
    ax.plot([x+2.5, x], [y-13, y-9], color=BLACK, linewidth=1.5)
    
    # Label
    ax.text(x, y-17, label, ha='center', va='top', fontsize=12, fontweight='bold')

# Draw Admin actor (left)
draw_actor(ax, admin_x, actor_y_start, "Admin")

# Draw Marketing Agent actor (right)
draw_actor(ax, marketing_x, actor_y_start, "Marketing Agent")

# Use case positions
# Left column (Admin use cases)
admin_col_x = 30
use_cases_admin = [
    "Login",
    "Kelola Data Tenant",
    "Kelola Data Property",
    "Kelola Data Kontrak",
    "Simpan Data"
]

# Right column (Marketing Agent use cases)
marketing_col_x = 70
use_cases_marketing = [
    "Login",
    "Lihat Dashboard Monitoring",
    "Lihat Tenant Expired",
    "Lihat Tenant Segera Habis",
    "Lihat Tenant Sangat Mendesak",
    "Lihat Detail Tenant/Property",
    "Auto Connect WhatsApp"
]

# Vertical spacing
admin_y_start = 75
admin_spacing = 8

marketing_y_start = 75
marketing_spacing = 7

# Draw use cases (ovals)
def draw_use_case(ax, x, y, text, width=18, height=5):
    """Draw a horizontal oval use case"""
    oval = Ellipse((x, y), width, height, fill=True, 
                  edgecolor=BLACK, linewidth=1.5, facecolor='white')
    ax.add_patch(oval)
    ax.text(x, y, text, ha='center', va='center', fontsize=9, fontweight='bold')
    return (x, y)

# Draw Admin use cases (left column)
admin_positions = []
for i, uc in enumerate(use_cases_admin):
    y = admin_y_start - (i * admin_spacing)
    pos = draw_use_case(ax, admin_col_x, y, uc)
    admin_positions.append(pos)

# Draw Marketing Agent use cases (right column)
marketing_positions = []
for i, uc in enumerate(use_cases_marketing):
    y = marketing_y_start - (i * marketing_spacing)
    pos = draw_use_case(ax, marketing_col_x, y, uc)
    marketing_positions.append(pos)

# Draw association lines (from actors to use cases)
def draw_association(ax, actor_x, actor_y, use_case_x, use_case_y):
    """Draw straight association line"""
    ax.plot([actor_x, use_case_x], [actor_y-9, use_case_y], 
            color=BLACK, linewidth=1.2, solid_capstyle='round')

# Connect Admin to left column use cases
for pos in admin_positions:
    draw_association(ax, admin_x, actor_y_start, pos[0], pos[1])

# Connect Marketing Agent to right column use cases
for pos in marketing_positions:
    draw_association(ax, marketing_x, actor_y_start, pos[0], pos[1])

# Draw include relationship (dashed line from "Kelola Data Kontrak" to "Simpan Data")
# Kelola Data Kontrak is at index 3 in admin list (0-based: Login=0, Tenant=1, Property=2, Kontrak=3)
# Simpan Data is at index 4

kontrak_pos = admin_positions[3]  # Kelola Data Kontrak
simpan_pos = admin_positions[4]  # Simpan Data

# Draw dashed include line (vertical downward)
ax.plot([kontrak_pos[0], kontrak_pos[0]], 
        [kontrak_pos[1]-2.5, simpan_pos[1]+2.5], 
        color=BLACK, linewidth=1.2, linestyle='--', dashes=(5, 3))

# Add <<include>> label
include_x = kontrak_pos[0] + 5
include_y = (kontrak_pos[1] + simpan_pos[1]) / 2
ax.text(include_x, include_y, "<<include>>", ha='left', va='center', 
        fontsize=8, fontstyle='italic')

# Add arrow to show direction (small arrowhead on the include line)
arrow_y = simpan_pos[1] + 2.5
ax.annotate('', xy=(kontrak_pos[0], arrow_y+0.8), 
            xytext=(kontrak_pos[0], arrow_y),
            arrowprops=dict(arrowstyle='->', color=BLACK, lw=1.2))

# Adjust layout and save
plt.tight_layout()

# Save as PNG with high DPI
output_path = r"C:\xampp\htdocs\mr-realty\uml_use_case_diagram.png"
plt.savefig(output_path, dpi=300, bbox_inches='tight', 
            facecolor='white', edgecolor='none')

print(f"UML Use Case Diagram saved to: {output_path}")
plt.close()