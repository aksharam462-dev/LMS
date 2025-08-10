import pandas as pd
import matplotlib.pyplot as plt

# Load the dataset
df = pd.read_csv('results.csv')

# Define the subjects
subjects = ['MATHS', 'SCIENCE', 'PHYSICS', 'ENGLISH', 'HINDI']

# Create subplots for each subject
fig, axs = plt.subplots(1, len(subjects), figsize=(20, 5))

# Iterate over subjects and plot the bar graph for pre and post marks
for i, subject in enumerate(subjects):
    pre_marks = df[f'PRE-{subject}']
    post_marks = df[f'POST-{subject}']
    reg_numbers = df['REG_NUMBER']
    
    # Plotting
    axs[i].bar(reg_numbers, pre_marks, width=0.4, label='PRE')
    axs[i].bar(reg_numbers, post_marks, width=0.4, label='POST', alpha=0.5)
    
    # Setting labels and title
    axs[i].set_xlabel('REG_NUMBER')
    axs[i].set_ylabel('Marks')
    axs[i].set_title(f'{subject} Marks')
    axs[i].legend()

plt.tight_layout()
plt.show()





