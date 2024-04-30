<!DOCTYPE html>
<html>
<head>
	
    <title></title>
<style>
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
th, td {
  padding-top: 10px;
  padding-bottom: 20px;
  padding-left: 30px;
  padding-right: 40px;
}
</style>

</head>
<body>
	<p>Hello,</p>
	<p>You got an enquiry from zafco website.</p>
	<br><br>
	<table>
	<tr>
		<td>
			Country
		</td>
		<td>
			{{ $content['body']['country'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			City
		</td>
		<td>
			{{ $content['body']['city'] }}		
		</td>
	</tr>
	
	
	<tr>
		<td>
			Request Type
		</td>
		<td>
			{{ $content['body']['request_type'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			First Name
		</td>
		<td>
			{{ $content['body']['first_name'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			Last Name
		</td>
		<td>
			{{ $content['body']['last_name'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			Email
		</td>
		<td>
			{{ $content['body']['email'] }} 
		</td>
	</tr>
	
	<tr>
		<td>
			Phone Number
		</td>
		<td>
			{{ $content['body']['telephone_code'] }} {{ $content['body']['phone_number'] }} 		
		</td>
	</tr>
	
	<tr>
		<td>
			Message
		</td>
		<td>
			{{ $content['body']['message'] }}
		</td>
	</tr>
	
	
	
	
	
	</table>
</body>
</html>