// Implemented by: LAALLAM MAHDI

$(document).ready(function() {
    $('#attendanceTable').on('change', '.present-checkbox, .participated-checkbox', function() {
        var row = $(this).closest('tr');
        var studentId = row.data('student-id');
        var isPresent = row.find('.present-checkbox').is(':checked') ? 1 : 0;
        var isParticipated = row.find('.participated-checkbox').is(':checked') ? 1 : 0;

        $.ajax({
            url: 'update_attendance.php',
            type: 'POST',
            data: {
                student_id: studentId,
                present: isPresent,
                participated: isParticipated
            },
            success: function(response) {
                $('#statusMessage')
                    .text('Attendance updated successfully!')
                    .css('color', 'green')
                    .fadeIn()
                    .delay(2000)
                    .fadeOut();
            },
            error: function() {
                $('#statusMessage')
                    .text('Error updating attendance. Please try again.')
                    .css('color', 'red')
                    .fadeIn();
            }
        });
    });
});
