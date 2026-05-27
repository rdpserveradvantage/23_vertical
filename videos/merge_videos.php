<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $videos = isset($_POST['videos']) ? explode(',', $_POST['videos']) : [];

    if (count($videos) > 0) {
        $currentDirectory = getcwd(); // Get current working directory
        $videoDirectory = $currentDirectory;
        
        // Generate timestamp here
        $timestamp = time(); 
        
        $fileList = $currentDirectory . '/videolist.txt'; // Output text file with video paths
        $fileContent = '';
        
        foreach ($videos as $video) {
            $videoPath = $videoDirectory . '/' . $video;
            $absolutePath = str_replace("\\", "/", realpath($videoPath));
            $fileContent .= "file '$absolutePath'\n";
        }

        file_put_contents($fileList, $fileContent);
        
        // Python executable and script
        $pythonExecutable = 'C:\Program Files\Python310\python.exe';  
        $pythonScript = $currentDirectory . '/merge_videos.py';  // Absolute path to the script

        // Pass the timestamp to Python script
        $command = "\"$pythonExecutable\" \"$pythonScript\" \"$timestamp\""; // Pass timestamp as argument

        // Change the working directory to the current directory
        chdir($currentDirectory);

        // Execute the command and capture the output
        $output = shell_exec($command . ' 2>&1'); // Capture both stdout and stderr
        // echo '<pre>' . $output . '</pre>'; // Print the output for debugging

        // Use the same timestamp for the output file
        $outputFile = $currentDirectory . '/merged_video_' . $timestamp . '.mp4';

        // Check if the output file exists
        if (file_exists($outputFile)) {
            echo "<div class='alert alert-success text-center'>Videos merged successfully!</div>";
            echo "<div class='text-center'>
                    <a href='./merged_video_" . $timestamp . ".mp4' class='btn btn-success' download>Download Merged Video</a>
                  </div>";

            $filename = "merged_video_" . $timestamp . ".mp4";
?>
<video width="600" controls>
  <source src="./<?php echo  $filename ?>" type="video/mp4">
  Your browser does not support the video tag.
</video>

<?php
        } else {
            echo "<div class='alert alert-danger text-center'>Error merging videos with PHP.</div>";
        }

        // Optionally remove the text file after processing
        // unlink($fileList);
    } else {
        echo "<div class='alert alert-danger text-center'>No videos selected for merging.</div>";
    }
} else {
    echo "<div class='alert alert-warning text-center'>Invalid request.</div>";
}
?>