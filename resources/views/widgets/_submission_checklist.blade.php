<div class="alert alert-info">
    <p class="mb-0 font-weight-bold h5" style="padding-bottom:10px;">Before you submit, make sure you have completed the following:</p>
    <ul>
        {{-- exclude form_id --}}
        @foreach (config('lorekeeper.submission_checklists.' . $type) as $key => $item)
            <li>
                {{ Form::checkbox('checklist[]', $item, false, ['class' => 'form-check-input submission-checklist-box']) }}
                {{ Form::label('checklist_' . $item, $item, ['class' => 'form-check-label']) }}
            </li>
        @endforeach
    </ul>
    <h5 class="text-danger"><i class="fas fa-exclamation"></i> Double check everything before clicking submit <i class="fas fa-exclamation"></i></h5>
    <p>If you did not complete all of the above, your submission may be rejected. Staff are not responsible for any issues that arise from incomplete submissions.</p>
</div>

<script>
    // ensure that the user has checked all the boxes before submitting
    $(document).ready(function() {
        $('form').submit(function(e) {
            e.preventDefault();
            let checkboxes = $('.submission-checklist-box');

            if (checkboxes.filter(':checked').length != checkboxes.length) {
                alert('Please ensure you have checked all the boxes before submitting.');
                return false;
            }

            this.submit();
        });
    });
</script>
