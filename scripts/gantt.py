import matplotlib.pyplot as plt
import matplotlib.dates as mdates
from datetime import datetime, timedelta

tasks = [
    ("Requirement Gathering & Planning", 1, 1),   # 10 Aug – 16 Aug
    ("Database Setup & Seeding", 2, 2),           # 17 Aug – 30 Aug
    ("User Authentication", 4, 2),                # 31 Aug – 13 Sep
    ("Browse/Search Books", 6, 2),                # 14 Sep – 27 Sep
    ("Book Details & Checkout", 8, 2),            # 28 Sep – 11 Oct
    ("Book Categories", 8, 1),                     # 28 Sep – 4 Oct (parallel)
    ("Order Management", 10, 1),                  # 12 Oct – 18 Oct
    ("Contact Form", 10, 1),                      # 12 Oct – 18 Oct (parallel)
    ("Admin Panel", 11, 3),                       # 19 Oct – 8 Nov
    ("UI/UX Enhancements", 14, 1),               # 9 Nov – 15 Nov
    ("Security Improvements", 14, 1),            # 9 Nov – 15 Nov (parallel)
    ("Configuration & Deployment", 15, 0.3)      # 16 Nov – 17 Nov (~2 days)
]

start_date = datetime(2025, 8, 10)

fig, ax = plt.subplots(figsize=(15, 9))

for task, start_week, duration in tasks:
    start = start_date + timedelta(weeks=start_week - 1)
    end = start + timedelta(weeks=duration)
    ax.barh(task, (end - start).days, left=start, height=0.6,
            align='center', color='#4FC3F7', edgecolor='black')

ax.set_title('Book Rental Website Gantt Chart (Aug 10 – Nov 10)', fontsize=16, weight='bold')
ax.set_xlabel('Timeline', fontsize=12)

total_weeks = int((datetime(2025, 11, 10) - start_date).days / 7) + 1
week_labels = [start_date + timedelta(weeks=w) for w in range(total_weeks)]
week_names = [f"Week {i+1}" for i in range(total_weeks)]
ax.set_xticks(week_labels)
ax.set_xticklabels(week_names, rotation=45, fontsize=10)

ax.invert_yaxis()
ax.tick_params(axis='y', labelsize=11)

# Add grid
ax.grid(True, which='major', axis='x', linestyle='--', alpha=0.5)

plt.tight_layout()

output_path = "Book_Rental_Website_Gantt_Chart.png"
plt.savefig(output_path)
plt.show()
