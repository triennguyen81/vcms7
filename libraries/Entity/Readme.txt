Class VSEntity là thư viện dành cho các Entity khác kế thừa nhằm đối tượng hoá các dữ liệu từ database.
* Các Entity trong module có thể được tạo với tên file theo quy tắc: VS[Tên module]Entity.php.
    Ví dụ: VSAdminEntity.php
* Entity extends từ VSEntity có thể tự overwrite properties và methods trong trường hợp muốn xử lý đặc biệt
cho dữ liệu ra vào đối với get & set.
* Nếu property của class con được khai báo, các tương tác sẽ ưu tiên cho property này.
* Property của class con bắt buộc phải khai báo theo dạng protected nếu muốn tận dụng và tương tác với các method
    của VSEntity. Đặc biệt là các properties có liên quan đến các field trong database.
* Tương tự như property, method cũng cần khai báo protected. Ngoại trừ các method chắc chắn không được gọi liên
    đới với VSEntity.
* Các class thừa kế VSEntity đều phải được load thông qua class extends từ VSModel.
Tham khảo /modules/cores/Adminmenu/VSAdminmenuEntity.php
* Call:
- Trường hợp load thông thường từ model của module.
$this->entity = VSEntity::getInstance()->load($this);
* Khi load Entity mà load thẳng VSEntity
$this->_entity = clone VSEntity::getInstance()->load($this, 'VSEntity');
thì nhớ clone nhé, ko là bị đụng
