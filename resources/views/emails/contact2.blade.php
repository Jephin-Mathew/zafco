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
	<p>You have received a new job application from the Zafco website.</p>
	<br><br>
	<table>
    <tr>
		<td>
			Job Title
		</td>
		<td>
			{{ $content['body']['Job_Title'] }}		
		</td>
	</tr>
	<tr>
		<td>
			First name
		</td>
		<td>
			{{ $content['body']['First_Name'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			Last Name
		</td>
		<td>
			{{ $content['body']['Last_Name'] }}		
		</td>
	</tr>
	
	
	<tr>
		<td>
			Email
		</td>
		<td>
			{{ $content['body']['Email'] }}		
		</td>
	</tr>
	
	<tr>
		<td>
			Phone Number
		</td>
		<td>
			{{ $content['body']['Phone_Number'] }}		
		</td>
	</tr>
	
	

	

	
	
	
	
	
	</table>
</body>
</html>