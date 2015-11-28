<?php if (!defined('FCRUD_PATH')) exit; ?>
<style>
.paginate {
    list-style: none;
    margin: 0;
    padding: 0;
    text-align: right;
    display: inline-block;
}
.paginate li {
    display: inline;
}
.paginate a {
    margin: 1px 2px;
    padding: 5px 10px;
    display: inline-block;
    text-decoration: none;
}
.paginate a:first-child, .paginate a.first {
    margin-left: 0;
}
.paginate a:last-child, .paginate a.last {
    margin-right: 0;
}
table.gridtable {
	color:#333333;
	border-width: 1px;
	border-color: #666666;
	border-collapse: collapse;
	width:100%;
}
table.gridtable th {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #dedede;
}
table.gridtable td {
	border-width: 1px;
	padding: 8px;
	border-style: solid;
	border-color: #666666;
	background-color: #ffffff;
}
.clear::after,.toolbar::after {
    clear: both;
}
.fcrud-error .fcrud-help-block{
    color:red;
}
</style>