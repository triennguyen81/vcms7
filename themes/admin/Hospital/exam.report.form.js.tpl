<script>
// Initialize select search for user and product
var $userIgnoreIds = '{{ report.getUserId }}';
var $userSearchData = {
    container: $('.exam-report-user'),
    url: '{{ BASE_URL }}hospital/suggestPatient',
    ignoreIds: function() {
        return $userIgnoreIds;
    },
    language: {
        errorLoading: function() {
            return '{% lang hospital_exam_report_no_user = 'Không tìm thấy người dùng mà bạn nhập. Vui lòng nhập vào mã và email bệnh nhân ở ô kế bên.' %}';
        }
    }
}

$(document).ready(function(){
    $vsAdmin.selectSearch($userSearchData);
    $('.exam-report-user').change(function() {
        $vsAdmin.post('{{ BASE_URL }}hospital/getPatientDataByUserId/', {
            data: { user_id: $(this).val() },
            success: function($response) {
                $('#email').val($response.patient.email);
            }
        });
    });
});
</script>
