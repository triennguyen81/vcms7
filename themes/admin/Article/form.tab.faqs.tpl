<div id="article-faqs" class="tab-pane" style="width:100%">
	<table class="table table-responsive table-hover table-striped">
		<thead>
			<tr>
				<th style="width: 30px;">{% lang credential_share_no = 'STT' %}</th>
				<th>{% lang faqs_question = 'Câu hỏi' %}</th>
				<th>{% lang faqs_answer = 'Trả hỏi' %}</th>
				<th style="width: 50px;">&nbsp;</th>
			</tr>
		</thead>
		<tbody>
			{% set items = article.getQuestions %}
			{% set questionCount = items|length %}
			{% for faqs in items %}
				<tr>
					<td class="question-no">{{ loop.index }}</td>
					<td>
						{{ faqs.getQuestion }}
					</td>
					<td>
						{{ faqs.getAnswer }}
					</td>
					<td>
						<button data-id="{{ faqs.getId }}" title="{% lang noedit credential_share_btn_delete_title = 'Xoá chia sẻ này' %}" type="button" class="faqs-question-btn-delete btn btn-danger">
							<i class="fa fa-close"></i>
						</button>
					</td>
				</tr>
			{% endfor %}
			<tr>
				<td class="question-no">{{ questionCount+1 }}</td>
				<td>
					<div class="form-group">
						<input type="text" name="faqs[question][]" class="form-control faqs-question">
					</div>

				</td>
				<td>
					<div class="form-group">
						<input type="text" name="faqs[answer][]" class="form-control faqs-answer">
					</div>
				</td>
				<td>
					<button title="{% lang noedit question_btn_add_title = 'Thêm câu hỏi' %}" type="button" class="faqs-btn-add btn btn-info">
						<i class="fa fa-plus"></i>
					</button>
				</td>
			</tr>
		</tbody>
	</table>
</div>
