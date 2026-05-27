<?php include ('./header.php');


$customer = $_REQUEST['customer'];
?>

<div class="page-content">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4" id="part1Dashboard"></div>
    <?php include ('./part2Dashboard.php'); ?>
    <!-- <div class="row" id="part2Dashboard"></div> -->
    <div class="row" id="part3Dashboard"></div>
    <?php include ('./part4Dashboard.php'); ?>
    
</div>

<script>
    $(document).ready(function () {
        var customer = '<?php echo $customer ; ?>'
        
        // function fetchDashboard2() {
        //     $.ajax({
        //         type: "POST",
        //         url: "./part2Dashboard.php",
        //         data: { customer: customer },
        //         success: function (response) {
        //             $("#part2Dashboard").html(response);
        //         },
        //         error: function (xhr, status, error) {
        //             console.error("AJAX Error: " + status + error);
        //         }
        //     });
        // }

        function fetchDashboard() {
            $.ajax({
                type: "POST",
                url: "./part1Dashboard.php",
                data: { customer: customer },
                success: function (response) {
                    $("#part1Dashboard").html(response);
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + status + error);
                }
            });
        }
        
        // Initial fetch
        fetchDashboard();
        // fetchDashboard2();

        // Refresh every 5 seconds
        setInterval(fetchDashboard, 5000);
        // setInterval(fetchDashboard2, 5000);

        
        $.ajax({
            type: "POST",
            url: "./part3Dashboard.php",
            data: {customer : customer},
            success: function (response) {
                $("#part3Dashboard").html(response);
            }
        });


    });
</script>

<?php include ('./footer.php'); ?>
