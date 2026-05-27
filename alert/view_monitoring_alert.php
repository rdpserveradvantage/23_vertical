<?php include('../header.php'); ?>
<style>
    #tabletop th:nth-child(5),
    /* Adjust for the correct column index if needed */
    #tabletop td:nth-child(5) {
        width: 300px;
    }
</style>
<script>

        function a(strPage, perpg) {

            var panelid = document.getElementById("panelid").value;
            var ATMID = document.getElementById("atmid").value;
            var compy = document.getElementById("compy").value;
            var DVRIP = document.getElementById("DVRIP").value;
            var from = document.getElementById("fromdate").value;
            var to = document.getElementById("todate").value;
            var viewalert = document.getElementById("viewalert").value;
            var panelmak = document.getElementById("panelmak").value;

            $('#loadingmessage').show();  // show the loading message.

            perp = '30';

            var Page = "";
            if (strPage != "") {
                Page = strPage;
            }


            $.ajax({

                type: 'POST',
                url: 'vmalert_process.php',
                data: 'panelid=' + panelid + '&ATMID=' + ATMID + '&DVRIP=' + DVRIP + '&from=' + from + '&to=' + to + '&Page=' + Page + '&perpg=' + perp + '&compy=' + compy + '&viewalert=' + viewalert + '&panelmak=' + panelmak,

                success: function (msg) {
                    // alert(msg);
                    $('#loadingmessage').hide(); // hide the loading message
                    document.getElementById("show").innerHTML = msg;
                    
                    var table = $('#example2').DataTable( {
                        lengthChange: false,
                        buttons: [ 'copy', 'excel', 'pdf', 'print']
                    } );
                
                    table.buttons().container()
                        .appendTo( '#example2_wrapper .col-md-6:eq(0)' );

                }
            })
        }
    </script>


<div class="page-content">

    
    

    <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        view Monitoring Alert

                        <select class="form-control form-control-sm mb-3" id="viewalert" name="viewalert">
                            <option value="1">All alert</option>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        panel id :<input class="form-control form-control-sm mb-3" type="text" name="panelid"
                            id="panelid">
                    </div>

                    <div class="col-sm-3">
                        DVRIP:<input class="form-control form-control-sm mb-3" type="text" name="DVRIP" id="DVRIP">

                    </div>

                    <div class="col-sm-3">
                        Company:<select class="form-control form-control-sm mb-3" id="compy" name="compy">
                            <option value="">--Select Company--</option>

                            <?php $qcompname = mysqli_query($conn, "select DISTINCT Customer from sites");
                            while ($datas = mysqli_fetch_array($qcompname)) {
                                ?>
                                <option value="<?php echo $datas[0]; ?>"><?php echo $datas[0]; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        Panel Make:<select class="form-control form-control-sm mb-3" id="panelmak" name="panelmak">
                            <option value="">--Select Panel--</option>

                            <?php
                            $qpanel = mysqli_query($conn, "select DISTINCT Panel_Make from sites");
                            while ($panels = mysqli_fetch_array($qpanel)) {
                                ?>
                                <option value="<?php echo $panels[0]; ?>"><?php echo $panels[0]; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-sm-3">
                        ATMID :

                        <input type="text" id="atmid" class="form-control form-control-sm mb-3" list="atmidOptions"
                            name="person" placeholder="Enter atmid ..." />
                        <datalist id="atmidOptions"></datalist>
                    </div>


                    <div class="col-sm-3">
                        From Date:<input class="form-control form-control-sm mb-3" type="date" id="fromdate"
                            value="<?php echo $date; ?>">

                    </div>

                    <div class="col-sm-3">
                        To Date:<input class="form-control form-control-sm mb-3" type="date" id="todate"
                            value="<?php echo $date; ?>">

                    </div>

                </div>
                <input class="badge bg-primary" type="button" name="submit" onclick="a('','')" value="search"></button>

                    <div id='loadingmessage' style='display:none;'>
                        <div class="spinner-grow" role="status" style="margin: auto;display: block;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>


            </div>

        </div>


        <br>

    <div id="show"></div>

</div>


    <script>
        $(document).ready(function () {
            $("#atmid").on('input', function () {
                var input = $(this).val();

                $.ajax({
                    type: "POST",
                    url: '../ajaxComponents/get_suggestions_atmid.php',
                    data: { input: input },
                    success: function (response) {
                        var datalist = $("#atmidOptions");
                        datalist.empty();

                        var suggestions = JSON.parse(response);

                        suggestions.forEach(function (suggestion) {
                            datalist.append($("<option>").attr('value', suggestion));
                        });
                    }
                });
            });
        });

    </script>
 
     

<script src="<?php echo BASE_URL; ?>/assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>


	<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable( {
				lengthChange: false,
				buttons: [ 'copy', 'excel', 'pdf', 'print']
			} );
		 
			table.buttons().container()
				.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
		} );
	</script>

<?php include('../footer.php'); ?>