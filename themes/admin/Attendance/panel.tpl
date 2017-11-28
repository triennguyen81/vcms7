<h3>Chào bạn {{ ADMIN.getFirstName }} {{ ADMIN.getLastName }}</h3>
<h4>Bấm vào nút bên dưới để {{ attendance?'Check out':'Check in' }}</h4>
<button type="submit" class="btn btn-info"><i class="fa fa-5x fa-sign-{{ attendance?'out':'in' }}"></i></button>
