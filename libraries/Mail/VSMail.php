<?php
/**
 * Class VSMail
 * @category Library
 * @package Mail
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Mail 1.0
 */

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

class VSMail
{
    private static $__instance = null;
    /**
     * Mailer
     * @var PHPMailer
     */
    protected $_mailer = null;

    /**
     * Save sent email to Sent Mail box. This one currently just test with Gmail.
     * @var boolean
     */
    protected $_saveSentMail = false;

    /**
     * List of Recipients place in TO.
     * @var array - Key is address and value is the name
     */
    protected $_to = [];

    /**
     * List of Reply-To.
     * @var array - Key is address and value is the name
     */
    protected $_replyTo = [];

    /**
     * List of Recipients place in CC.
     * @var array - Key is address and value is the name
     */
    protected $_cc = [];

    /**
     * List of Recipients place in BCC.
     * @var array - Key is address and value is the name
     */
    protected $_bcc = [];

    protected $_subject = '';
    protected $_body    = '';
    protected $_altBody = '';

    /**
     * @var array $_headers
     */
    protected $_headers = array();

    /**
     * @var string $_parameters
     */
    protected $_params;

    /**
     * @var array $_attachments
     */
    protected $_attachments = array();

    /**
     * @var string $_uid
     */
    protected $_uid;

    /**
     * __construct
     *
     * Resets the class properties.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Make this one private to prevent many instance
     * @author BabyWolf (Tony Nguyen)
     */
    private function __construct()
    {
        // General configuration
        $this->_mailer          = new PHPMailer(true);
        $this->_mailer->CharSet = "utf-8";
        $this->_mailer->isSMTP(); // Set mailer to use SMTP
        $this->_mailer->Host       = VSSetting::s('email_smtp_host', 'smtp.gmail.com'); // Specify main and backup SMTP servers
        $this->_mailer->SMTPAuth   = true; // Enable SMTP authentication
        $this->_mailer->Username   = VSSetting::s('email_stmp_username', 'truyen.nq@vietsol.net'); // SMTP username
        $this->_mailer->Password   = VSSetting::s('email_smtp_password', 'truyen1234'); // SMTP password
        $this->_mailer->SMTPSecure = VSSetting::s('email_smtp_encryption', 'tls'); // Enable TLS encryption, `ssl` also accepted
        $this->_mailer->Port       = VSSetting::s('email_smtp_port', '587'); // TCP port to connect to

        // Set default sender information
        $this->setFrom(VSSetting::s('email_admin_address', 'tech@vietsol.net'), VSSetting::s('email_admin_name', 'VS System Adminstrator'));
        // Set default content
        $this->_mailer->isHTML(true); // Set email format to HTML
        // Other configuration
        $this->_saveSentMail = empty(VSSetting::s('email_save_sent_email', 0)) ? false : true;

        $this->reset();
    }

    /**
     * Method to save sent email to Sent Folder.
     * This method just placed here for more later option. It currently does not tested yet.
     * IMAP commands requires the PHP IMAP Extension, found at: https://php.net/manual/en/imap.setup.php
     * Function to call which uses the PHP imap_*() functions to save messages: https://php.net/manual/en/book.imap.php
     * You can use imap_getmailboxes($imapStream, '/imap/ssl') to get a list of available folders or labels, this can
     * be useful if you are trying to get this working on a non-Gmail IMAP server.
     * @param  PHPMailer $mailer
     * @return bool
     */
    public function save($mailer, $folderName = 'Sent Mail')
    {
        // // You can change 'Sent Mail' to any other folder or tag
        // $path = '{imap.gmail.com:993/imap/ssl}[Gmail]/'.$folderName;
        // // Tell your server to open an IMAP connection using the same username and password as you used for SMTP
        // $imapStream = imap_open($path, $mail->Username, $mail->Password);
        // $result = imap_append($imapStream, $path, $mail->getSentMIMEMessage());
        // imap_close($imapStream);
        // return $result;
    }

    /**
     * Reset all data.
     * @return VSMail
     */
    public function reset()
    {
        $this->_to          = [];
        $this->_cc          = [];
        $this->_bcc         = [];
        $this->_replyTo     = [];
        $this->_headers     = [];
        $this->_subject     = '';
        $this->_body        = '';
        $this->_altBody     = '';
        $this->_attachments = [];
        // $this->_uid         = $this->getUniqueId();

        return $this;
    }

    /**
     * Reset to
     * @return VSMail instance
     */
    public function resetTo()
    {
        $this->_to = [];

        return $this;
    }

    /**
     * setBCC
     *
     * @param string $email The email address to send to.
     * @param string $name  The name of the person to send to.
     *
     * @return VSMail object
     */
    public function setBCC($email, $name)
    {
        $this->_bcc[] = array(
            'email' => $this->filterEmail($email),
            'name'  => $this->encodeUtf8($this->filterName($name)),
        );

        return $this;
    }

    /**
     * getTo
     *
     * Return an array of formatted To addresses.
     *
     * @return array
     */
    public function getTo()
    {
        return $this->_to;
    }

    /**
     * Set the email subject.
     * @param string $subject The email subject
     * @return VSMail
     */
    public function setSubject($subject = '')
    {
        $this->_subject = $this->makeSafe((string) $subject);

        return $this;
    }

    /**
     * getSubject function.
     *
     * @return string
     */
    public function getSubject()
    {
        return $this->_subject;
    }

    /**
     * Set email message (body).
     * @param string $message The message to send.
     * @return VSMail
     */
    public function setMessage($message = '')
    {
        $this->_body = str_replace("\n.", "\n..", (string) $message);
        return $this;
    }

    /**
     * Get the current set message.
     * @return string
     */
    public function getMessage()
    {
        return $this->_body;
    }

    /**
     * addAttachment
     *
     * @param string $path     The file path to the attachment.
     * @param string $filename The filename of the attachment when emailed.
     *
     * @return SimpleMail
     */
    public function addAttachment($path, $filename = null)
    {
        $filename             = empty($filename) ? basename($path) : $filename;
        $this->_attachments[] = array(
            'path' => $path,
            'file' => $filename,
            'data' => $this->getAttachmentData($path),
        );
        return $this;
    }

    /**
     * getAttachmentData
     *
     * @param string $path The path to the attachment file.
     *
     * @return string
     */
    public function getAttachmentData($path)
    {
        $filesize   = filesize($path);
        $handle     = fopen($path, "r");
        $attachment = fread($handle, $filesize);
        fclose($handle);
        return chunk_split(base64_encode($attachment));
    }

    /**
     * addMailHeader
     *
     * @param string $header The header to add.
     * @param string $email  The email to add.
     * @param string $name   The name to add.
     *
     * @return SimpleMail
     */
    public function addMailHeader($header, $email = null, $name = null)
    {
        $address          = $this->formatHeader((string) $email, (string) $name);
        $this->_headers[] = sprintf('%s: %s', (string) $header, $address);
        return $this;
    }

    /**
     * addGenericHeader
     *
     * @param string $header The generic header to add.
     * @param mixed  $value  The value of the header.
     *
     * @return SimpleMail
     */
    public function addGenericHeader($header, $value)
    {
        $this->_headers[] = sprintf(
            '%s: %s',
            (string) $header,
            (string) $value
        );
        return $this;
    }

    /**
     * getHeaders
     *
     * Return the headers registered so far as an array.
     *
     * @return array
     */
    public function getHeaders()
    {
        return $this->_headers;
    }

    /**
     * setAdditionalParameters
     *
     * Such as "-fyouremail@yourserver.com
     *
     * @param string $additionalParameters The addition mail parameter.
     *
     * @return SimpleMail
     */
    public function setParameters($additionalParameters)
    {
        $this->_params = (string) $additionalParameters;
        return $this;
    }

    /**
     * getAdditionalParameters
     *
     * @return string
     */
    public function getParameters()
    {
        return $this->_params;
    }

    /**
     * hasAttachments
     *
     * Checks if the email has any registered attachments.
     *
     * @return bool
     */
    public function hasAttachments()
    {
        return !empty($this->_attachments);
    }

    /**
     * assembleAttachment
     *
     * @return string
     */
    public function assembleAttachmentHeaders()
    {
        $head   = array();
        $head[] = "MIME-Version: 1.0";
        $head[] = "Content-Type: multipart/mixed; boundary=\"{$this->_uid}\"";

        return join(PHP_EOL, $head);
    }

    /**
     * assembleAttachmentBody
     *
     * @return string
     */
    public function assembleAttachmentBody()
    {
        $body   = array();
        $body[] = "This is a multi-part message in MIME format.";
        $body[] = "--{$this->_uid}";
        $body[] = "Content-type:text/html; charset=\"utf-8\"";
        $body[] = "Content-Transfer-Encoding: 7bit";
        $body[] = "";
        $body[] = $this->_message;
        $body[] = "";
        $body[] = "--{$this->_uid}";

        foreach ($this->_attachments as $attachment) {
            $body[] = $this->getAttachmentMimeTemplate($attachment);
        }

        return implode(PHP_EOL, $body);
    }

    /**
     * getAttachmentMimeTemplate
     *
     * @param array  $attachment An array containing 'file' and 'data' keys.
     *
     * @return string
     */
    public function getAttachmentMimeTemplate($attachment)
    {
        $file = $attachment['file'];
        $data = $attachment['data'];

        $head   = array();
        $head[] = "Content-Type: application/octet-stream; name=\"{$file}\"";
        $head[] = "Content-Transfer-Encoding: base64";
        $head[] = "Content-Disposition: attachment; filename=\"{$file}\"";
        $head[] = "";
        $head[] = $data;
        $head[] = "";
        $head[] = "--{$this->_uid}";

        return implode(PHP_EOL, $head);
    }

    /**
     * Check if a string is a valid email address format.
     * @param  string  $string
     * @return mixed - FALSE if not valid, otherwise email address.
     */
    public static function filterAddress($string = '')
    {
        $rule = [
            "\r" => '',
            "\n" => '',
            "\t" => '',
            '"'  => '',
            ','  => '',
            '<'  => '',
            '>'  => '',
        ];

        $string = strtr($string, $rule);
        return VSFilter::email($string);
    }

    /**
     * Deprecated.
     */
    public function setCc($email = '', $name = '')
    {
        VSException::deprecated(__METHOD__, 'VSMail::addCc()');
    }

    /**
     * Add to recipients list in CC.
     * @param  string $email
     * @param  string $name
     * @return VSMail
     */
    public function addCc($email = '', $name = '')
    {
        if (empty($email) || false === self::filterAddress()) {
            return;
        }

        $this->_cc[] = [
            'email' => $this->filterAddress($email),
            'name'  => $this->encodeUtf8($this->filterName($name)),
        ];

        return $this;
    }

    /**
     * Add to recipients list in REPLY-TO.
     * @param  string $email
     * @param  string $name
     * @return VSMail
     */
    public function addReplyTo($email = '', $name = '')
    {
        if (empty($email) || false === $this->filterAddress($email)) {
            return;
        }

        $this->_replyTo[] = [
            'email' => $this->filterAddress($email),
            'name'  => $this->encodeUtf8($this->filterName($name)),
        ];

        return $this;
    }

    /**
     * Deprecated from version 7.5, VSMail 1.1
     */
    public function setTo($email = '', $name = '')
    {
        VSException::deprecated(__METHOD__, 'VSMail::addTo');
    }

    /**
     * Add to recipients list in TO.
     * @param  string $email
     * @param  string $name
     * @return VSMail
     */
    public function addTo($email = '', $name = '')
    {
        if (empty($email) || false === $this->filterAddress($email)) {
            return;
        }

        $this->_to[] = [
            'email' => $this->filterAddress($email),
            'name'  => $this->encodeUtf8($this->filterName($name)),
        ];

        return $this;
    }

    /**
     * Set sender email information.
     * @param  string $email
     * @param  string $name
     * @throws VSException
     * @return VSMail
     */
    public function setFrom($email = '', $name = '')
    {
        if (empty($email) || false === self::filterAddress($email)) {
            throw new VSException('Email address is empty or not valid');
        }

        $this->_mailer->setFrom($email, $name);

        return $this;
    }

    /**
     * Start sending email process.
     * @throws VSException on no 'To: ' address to send to.
     * @return boolean
     */
    public function send()
    {
        if (empty($this->_to)) {
            throw new VSException('Unable to send, no recipients address has been set.');
        }

        try {
            //echo "string";exit();
            // Add to address from array to
            foreach ($this->_to as $to) {

                $this->_mailer->addAddress($to['email'], $to['name']);
                
            }

            // Add reply to address
            foreach ($this->_replyTo as $replyTo) {
                $this->_mailer->addReplyTo($replyTo['email'], $to['name']);
            }

            // Add cc address from array cc
            foreach ($this->_cc as $cc) {

                $this->_mailer->AddCC($cc['email'], $cc['name']);
            }

            // Add bcc address from array bcc
            foreach ($this->_bcc as $bcc) {
                $this->_mailer->AddBCC($bcc['email'], $bcc['name']);
            }

            $message = $this->_body;
            if ($this->hasAttachments()) {
                $message = $this->assembleAttachmentBody();
                $headers .= PHP_EOL . $this->assembleAttachmentHeaders();

                foreach ($this->_attachments as $attachment) {
                    echo $this->_mailer->Host;exit();
                    $this->_mailer->addAttachment($attachment['path'] . $attachment['file']); // Add attachments
                }
            }
            // else {
            //     $message = $this->getWrapMessage();
            // }

            $this->_mailer->Subject = $this->_subject;
            $this->_mailer->Body    = $message;

            if (!$this->_mailer->send()) {
                throw new VSException('Mailer Error: ' . $this->_mailer->ErrorInfo);
            }

            // Clear all address after email sent
            $this->_mailer->clearAddresses();
        } catch (PHPMailerException $e) {
            throw new VSException($e->getMessage());
        } catch (VSException $e) {throw $e;}

        return true;
    }

    /**
     * debug
     *
     * @return string
     */
    public function debug()
    {
        return '<pre>' . print_r($this, true) . '</pre>';
    }

    /**
     * magic __toString function
     *
     * @return string
     */
    public function __toString()
    {
        return print_r($this, true);
    }

    /**
     * formatHeader
     *
     * Formats a display address for emails according to RFC2822 e.g.
     * Name <address@domain.tld>
     *
     * @param string $email The email address.
     * @param string $name  The display name.
     *
     * @return string
     */
    public function formatHeader($email, $name = null)
    {
        $email = $this->filterEmail($email);
        if (empty($name)) {
            return $email;
        }
        $name = $this->encodeUtf8($this->filterName($name));
        return sprintf('"%s" <%s>', $name, $email);
    }

    /**
     * encodeUtf8
     *
     * @param string $value The value to encode.
     *
     * @return string
     */
    public function encodeUtf8($value)
    {
        $value = trim($value);
        if (preg_match('/(\s)/', $value)) {
            return $this->encodeUtf8Words($value);
        }
        return $this->encodeUtf8Word($value);
    }

    /**
     * encodeUtf8Word
     *
     * @param string $value The word to encode.
     *
     * @return string
     */
    public function encodeUtf8Word($value)
    {
        return sprintf('=?UTF-8?B?%s?=', base64_encode($value));
    }

    /**
     * encodeUtf8Words
     *
     * @param string $value The words to encode.
     *
     * @return string
     */
    public function encodeUtf8Words($value)
    {
        $words   = explode(' ', $value);
        $encoded = array();
        foreach ($words as $word) {
            $encoded[] = $this->encodeUtf8Word($word);
        }
        return join($this->encodeUtf8Word(' '), $encoded);
    }

    /**
     * filterName
     *
     * Removes any carriage return, line feed or tab characters. Replaces
     * double quotes with single quotes and angle brackets with square
     * brackets, before sanitizing the string and stripping out html tags.
     *
     * @param string $name The name to filter.
     *
     * @return string
     */
    public function filterName($name)
    {
        $rule = array(
            "\r" => '',
            "\n" => '',
            "\t" => '',
            '"'  => "'",
            '<'  => '[',
            '>'  => ']',
        );
        $filtered = filter_var(
            $name,
            FILTER_SANITIZE_STRING,
            FILTER_FLAG_NO_ENCODE_QUOTES
        );

        return trim(strtr($filtered, $rule));
    }

    /**
     * Removes ASCII control characters including any carriage return, line
     * feed or tab characters.
     * @param string $data The data to filter.
     * @return string
     */
    public static function makeSafe($data)
    {
        return filter_var($data, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    }

    /**
     * getHeadersForSend
     *
     * @return string
     */
    public function getHeadersForSend()
    {
        if (empty($this->_headers)) {
            return '';
        }
        return join(PHP_EOL, $this->_headers);
    }

    /**
     * getToForSend
     *
     * @return string
     */
    public function getToForSend()
    {
        if (empty($this->_to)) {
            return '';
        }
        return join(', ', $this->_to);
    }

    /**
     * getUniqueId
     *
     * @return string
     */
    public function getUniqueId()
    {
        return md5(uniqid(time()));
    }
}
