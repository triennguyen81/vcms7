<div class="modal fade in" id="modal-question" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Thêm câu hỏi</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form action="/formquestion/send" method="post" id="frm-question">
				<div class="modal-body">
					<div id="question-message"></div>
					
					<div class="form-group">
						<label for="ct-question">Câu hỏi</label>
						<textarea id="ct-content" name="content" rows="8" class="form-control">{{ contact.getContent }}</textarea>
					</div>
					<div class="form-group">
						<label for="ct-answer">Trả lời</label>
						<textarea id="ct-content" name="content" rows="8" class="form-control">{{ contact.getContent }}</textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
					<button class="btn btn-primary" type="submit">
						<i class="fa fa-send"></i>
						Gửi</button>
				</div>
			</form>
		</div>
	</div>
</div>