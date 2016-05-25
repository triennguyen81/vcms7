* Thẻ dùng để kiểm tra permission và render template nằm trong tag này.
* Thẻ này dùng để hỗ trơ chế độ phân quyền nhanh trong "Chế độ phân quyền" của admin.
Đoạn template trong tag này sẽ thay bằng chức năng phân quyền nhanh (biểu tượng ổ khoá)
với chế độ này. Nếu muốn ổ khoá xuất hiện đúng vị trí mong muốn có thể dùng thẻ:
    <hasperm>html content thay thế bởi ổ khoá</hasperm>.
* Cách sử dụng:
    {% hasperm 'path1' 'path2' %}html content here{% endperm %}
* Trong trường hợp không muốn xuất hiện ổ khoá trong chế độ phân quyền. Thêm 'nolock'
phía sau hasperm.
