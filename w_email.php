
<?php
	$send_name = $user;
	$send_email = $email;
	$subject = "Senha de acesso.";
	$message = "
					<table>
						<tr>
							<td>Suas credenciais seguem abaixo para acesso ao sistema de cadastro de amostras.</td>
						</tr>
						<tr>
							<td>User: ".$user."</td>
						</tr>
						<tr>
							<td>Pass: ".$pass."</td>
						</tr>
						<tr>
							<td>Level: ".$perfil."</td>
						</tr>
						<tr>
							<td><a href='https://datalab.in.net/cancer/index.php' >DataLab/Cancer</a></td>
						</tr>
					</table>
				";

	echo $message;
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

	require '../framework/PHPMailer/src/Exception.php';
	require '../framework/PHPMailer/src/PHPMailer.php';
	require '../framework/PHPMailer/src/SMTP.php';

	// Instantiation and passing `true` enables exceptions
	$mail = new PHPMailer(true);

	try {

		//Server settings
		// $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
		$mail->isSMTP();                                            // Send using SMTP
		$mail->Host       = 'smtp.flockmail.com';                    // Set the SMTP server to send through
		$mail->SMTPAuth   = true;                                   // Enable SMTP authentication
		$mail->Username   = 'admin@datalab.in.net';                     // SMTP username
		$mail->Password   = 'hGa8yG7Q';                               // SMTP password
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
		$mail->Port       = 587;                                    // TCP port to connect to

		//Recipients
		$mail->setFrom('admin@datalab.in.net', 'DataLab');
		$mail->addAddress($send_email, $send_name);     // Add a recipient
		// $mail->addAddress('ellen@example.com');               // Name is optional
		// $mail->addReplyTo('info@example.com', 'Information');
		// $mail->addCC('cc@example.com');
		// $mail->addBCC('bcc@example.com');

		// Attachments
		$mail->addAttachment('imagens/DataLab_Logo_2020-02-23.jpg');         // Add attachments
		// $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

		// Content
		$mail->isHTML(true);                                  // Set email format to HTML
		$mail->Subject = $subject;
		$mail->Body    = $message;							  //Text for HTML mail clients
		// $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

		$mail->send();
		echo 'Message has been sent';
	} catch (Exception $e) {
		echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
	}
/*
	require 'PHPMailer/PHPMailerAutoload.php';
	$conta_email = 0;
	$conta_email++;
	$send_email = 'gfsilveira@gmail.com';
	$subject = "Test 3";
	$message = 'Teste message';

	$email[$conta_email] = new PHPMailer();
	// $email[$conta_email]->IsSMTP();
	// $email[$conta_email]->Host       = "localhost";
	// $email[$conta_email]->Port       = 25;
	// $email[$conta_email]->setFrom('admin@datalab.in.net', 'Test 1');
	// $email[$conta_email]->Subject    = $title;
	// $email[$conta_email]->addAddress($e_mail, 'Test 2');
	// $email[$conta_email]->IsHTML     = (true);
	// $email[$conta_email]->Body       = $message;
	$email[$conta_email]->IsSMTP();
	$email[$conta_email]->SMTPAuth   = true;                  // enable SMTP authentication
	$email[$conta_email]->SMTPSecure = "STARTTLS";                 // sets the prefix to the servier
	$email[$conta_email]->Host       = "smtp.flockmail.com";      // sets GMAIL as the SMTP server
	$email[$conta_email]->Port       = 587;                   // set the SMTP port for the GMAIL server
	$email[$conta_email]->Username   = "admin";  // GMAIL username
	$email[$conta_email]->Password   = "hGa8yG7Q";            // GMAIL password
	// $email[$conta_email]->AddReplyTo("bioterc@fiocruz.br","Estoque atualizado");
	$email[$conta_email]->From       = "admin@datalab.in.net";
	$email[$conta_email]->FromName   = "Teste 1";
	$email[$conta_email]->Subject    = "Teste 2";
	$email[$conta_email]->AddAddress($send_email);
	$email[$conta_email]->IsHTML(true);
	$email[$conta_email]->Subject  = $subject;
	$email[$conta_email]->Body = $message;
	if(!$email[$conta_email]->Send()) {
		echo 'Message was not sent.<br /><br />';
		echo $email[$conta_email]->ErrorInfo;
	} else {
		echo "Message sent";
	}
	$email[$conta_email]->ClearAllRecipients();
	$email[$conta_email]->ClearAttachments();
*/
?>
