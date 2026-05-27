<?php include('../header.php'); ?>

<div class="page-content">


    <?php
    $directory = 'C:\\Users\\superadmin2\\Desktop\\AI\\India_1';
    $projectDirectory = 'C:\\wamp64\\www\\vertical\\videos';
    $folders = array_filter(glob($directory . '/*'), 'is_dir');

    $selectedFolder = '';
    $fromDatetime = '';
    $toDatetime = '';
    $filteredFiles = [];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $selectedFolder = $_POST['folderSelect'];
        $fromDatetime = $_POST['fromDatetime'];
        $toDatetime = $_POST['toDatetime'];

        $fromTimestamp = strtotime($fromDatetime);
        $toTimestamp = strtotime($toDatetime);

        $selectedFolderPath = $directory . '\\' . $selectedFolder . '\\' . date('Y-m-d', $fromTimestamp);
        $files = glob($selectedFolderPath . '\\*.mp4');

        $filteredFiles = array_filter($files, function ($file) use ($fromTimestamp, $toTimestamp) {
            $filename = basename($file, '.mp4');
            // Extract the datetime part from the filename
            $datetimeParts = explode('-', $filename);
            $datetimeString = $datetimeParts[0] . '-' . $datetimeParts[1] . '-' . $datetimeParts[2] . ' ' . $datetimeParts[3] . ':' . $datetimeParts[4] . ':' . $datetimeParts[5];
            $fileTimestamp = strtotime($datetimeString);
            return $fileTimestamp >= $fromTimestamp && $fileTimestamp <= $toTimestamp;
        });

        // Create new directory inside the project directory
        $newDirectory = $projectDirectory . '\\' . $selectedFolder . '\\' . date('Y-m-d', $fromTimestamp) . '\\videos';
        if (!file_exists($newDirectory)) {
            mkdir($newDirectory, 0777, true);
        }

        // Copy filtered files to the new directory
        foreach ($filteredFiles as $file) {
            copy($file, $newDirectory . '\\' . basename($file));
        }

        // Update filteredFiles to point to the new directory
        $filteredFiles = glob($newDirectory . '\\*.mp4');

    }
    ?>

    <form action="" method="post" class="mb-5">

        <div class="row">
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="folderSelect">Select Folder:</label>
                    <select name="folderSelect" id="folderSelect" class="form-control form-control-sm mb-3">
                        <?php foreach ($folders as $folder): ?>
                            <option value="<?php echo basename($folder); ?>" <?php echo ($selectedFolder == basename($folder)) ? 'selected' : ''; ?>>
                                <?php echo basename($folder); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="fromDatetime">From Datetime:</label>
                    <input type="datetime-local" id="fromDatetime" name="fromDatetime" class="form-control form-control-sm mb-3"
                        value="<?php echo $fromDatetime; ?>">
                </div>

            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="toDatetime">To Datetime:</label>
                    <input type="datetime-local" id="toDatetime" name="toDatetime" class="form-control form-control-sm mb-3"
                        value="<?php echo $toDatetime; ?>">
                </div>

            </div>
        </div>


        <button type="submit" class="badge bg-primary">Submit</button>
    </form>

    <?php if (!empty($filteredFiles)): ?>
        <h2>Filtered Files:</h2>
        <div class="row">
            <?php foreach ($filteredFiles as $file): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">

                        <?php $newfilename = str_replace('C:/wamp64/www/vertical/videos/', '', str_replace('\\', '/', $file));
                        ;
                        $videos[] = $newfilename ; 
                        ?>
                        <video controls class="card-img-top">
                            <source src="<?php echo $newfilename; ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo basename($file); ?></h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>


            <?php 
        echo "<form action='merge_videos.php' method='POST'>";
        echo "<input type='hidden' name='videos' value='" . implode(',',  $videos) . "'>";
        echo "<button type='submit' class='btn'>Merge Videos</button>";
        echo "</form>";
        echo "</div>";
        echo "<div class='col-6 merge-button text-center'>";
        echo "<a class='btn' href='https://comfort.ifiber.in:8080/videofusion/live_view_new.php' target='_blank'>Live View</a>";
        echo "</div>";

?>

        </div>
    <?php endif; ?>

</div>
<?php include('../footer.php'); ?>