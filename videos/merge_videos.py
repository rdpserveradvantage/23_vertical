import subprocess
import os
import sys

# Get timestamp from the command-line argument
timestamp = sys.argv[1]  # This will capture the timestamp passed from PHP
# timestamp = 'saff'
# List of video files you want to merge


# Directory containing the videos
video_directory = r"C:/wamp64/www/vertical/videos/"
file_list = r"C:/wamp64/www/vertical/videos/videolist.txt"


# Use the same timestamp for the output file
output_file = f"C:/wamp64/www/vertical/videos/merged_video_{timestamp}.mp4"

# Read the video list from the file
with open(file_list, 'r') as f:
    videos = f.readlines()

# Create the videolist.txt file for FFmpeg input
with open(file_list, 'w') as f:
    for video in videos:
        # Write each video file path in the required format
        f.write(video)

# FFmpeg command
command = [
    "C:/ffmpeg/bin/ffmpeg.exe", "-f", "concat", "-safe", "0", "-i", file_list, "-c:v", "copy", "-c:a", "aac", output_file
]

# Run the FFmpeg command using subprocess
try:
    print("Running command:", ' '.join(command))
    result = subprocess.run(command, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

    # Capture output and error
    stdout_output = result.stdout
    stderr_output = result.stderr

    # Print output for debugging
    print("FFmpeg output:", stdout_output)
    print("FFmpeg error:", stderr_output)

    # Check if the output file was created successfully
    if os.path.exists(output_file):
        print(f"Video merged successfully! Output file: {output_file}")
    else:
        print("Error merging videos with Python.")

except Exception as e:
    print(f"Error executing FFmpeg command: {e}")