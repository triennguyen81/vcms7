<div class="contianer">
<form action="{{ MODULE_URL}}savequestion/{{ question.getId }}" method="post" id="frm-question">
	<div class="box-header">
	<h2>Chỉnh sửa câu hỏi</h2>
	</div>
	<div class="modal-body">
		<div id="question-message"></div>
		<input type="hidden" name="url_return" value="{{ urlReturn }}">
		<div class="form-group">
			<label for="ct-question">Câu hỏi</label>
			<textarea id="ct-content" name="question" rows="8" class="form-control">{{ question.getQuestion }}</textarea>
		</div>
		<div class="form-group">
			<label for="ct-answer">Trả lời</label>
			<textarea id="ct-content" name="answer" rows="8" class="form-control">{{ question.getAnswer }}</textarea>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-dismiss="modal">Bỏ qua</button>
		<button class="btn btn-primary" type="submit">
			<i class="fa fa-send"></i>
			Lưu</button>
	</div>
</form>
</div>