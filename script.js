
$(document).ready(function() {

    function loadStatistics() {

        $.ajax({
            url: "statistics.php",
            type: "GET",
            dataType: "json",

            success: function(data) {

                $("#total").text(data.total);
                $("#students").text(data.students);
                $("#professors").text(data.professors);

            },

            error: function() {
                alert("Error loading statistics");
            }
        });
    }

    $("#refresh").click(function() {
        loadStatistics();
    });

    loadStatistics();

});

