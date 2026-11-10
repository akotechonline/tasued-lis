<?php
/**
 * Research submissions: anyone can send a project, dissertation, thesis or paper to be
 * featured in the Research Repository. Each submission becomes a "pending" research
 * record. The department is emailed, reviews it in the admin, and approves (published)
 * or declines it; the submitter is emailed at each step.
 *
 * Shortcode: [tl_research_submit]
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

define( 'TL_SUB_MAX_MB', 15 );    // Per file.
define( 'TL_SUB_MAX_FILES', 5 );
define( 'TL_SUB_MAX_TOTAL_MB', 50 );

function tl_sub_types() {
	return array( 'Undergraduate project', "Master's dissertation", 'PhD thesis', 'SIWES report', 'Journal article or conference paper', 'Other research' );
}

/**
 * Document types accepted, with the bytes each real file starts with.
 * Office files are checked again by WordPress against the server's file-type database.
 */
function tl_sub_file_types() {
	$ole = "\xD0\xCF\x11\xE0";
	$zip = "PK\x03\x04";
	return array(
		'pdf'  => array( 'application/pdf', '%PDF-' ),
		'doc'  => array( 'application/msword', $ole ),
		'docx' => array( 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', $zip ),
		'odt'  => array( 'application/vnd.oasis.opendocument.text', $zip ),
		'rtf'  => array( 'application/rtf', '{\\rtf' ),
		'txt'  => array( 'text/plain', '' ),
		'ppt'  => array( 'application/vnd.ms-powerpoint', $ole ),
		'pptx' => array( 'application/vnd.openxmlformats-officedocument.presentationml.presentation', $zip ),
		'odp'  => array( 'application/vnd.oasis.opendocument.presentation', $zip ),
		'xls'  => array( 'application/vnd.ms-excel', $ole ),
		'xlsx' => array( 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $zip ),
		'ods'  => array( 'application/vnd.oasis.opendocument.spreadsheet', $zip ),
		'csv'  => array( 'text/csv', '' ),
	);
}

/** Checks one uploaded file by size, extension and content. Returns the extension, or '' if it is not acceptable. */
function tl_sub_file_ok( $tmp, $name, $size ) {
	$types = tl_sub_file_types();
	$ext   = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( ! isset( $types[ $ext ] ) || $size <= 0 || $size > TL_SUB_MAX_MB * MB_IN_BYTES || ! $tmp || ! is_uploaded_file( $tmp ) ) {
		return '';
	}
	$head = (string) file_get_contents( $tmp, false, null, 0, 8192 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$sig  = $types[ $ext ][1];
	if ( '' === $sig ) {
		// Plain text and CSV: no binary content.
		return false === strpos( $head, "\0" ) ? $ext : '';
	}
	if ( 0 !== strpos( $head, $sig ) ) {
		return '';
	}
	$mimes = array_map( function ( $t ) { return $t[0]; }, $types );
	$chk   = wp_check_filetype_and_ext( $tmp, $name, $mimes );
	return $chk['ext'] && $chk['type'] ? $ext : '';
}

/** Signed values for the anti-robot checks: the form's start time, the check question and the script key. */
function tl_sub_sig( $t, $answer ) {
	return wp_hash( 'tl_rs|' . (int) $t . '|' . (int) $answer, 'nonce' );
}
function tl_sub_js_key( $t ) {
	return substr( wp_hash( 'tl_rs_js|' . (int) $t, 'nonce' ), 0, 16 );
}

/** Counts blocked robot attempts (shown under Appearance → Security); logs at most one entry per connection an hour. */
function tl_sub_blocked( $why ) {
	update_option( 'tl_rs_blocked', (int) get_option( 'tl_rs_blocked', 0 ) + 1, false );
	$key = 'tl_rsb_' . md5( tl_sec_ip() );
	if ( ! get_transient( $key ) ) {
		set_transient( $key, 1, HOUR_IN_SECONDS );
		tl_sec_log( 'research-blocked', $why );
	}
}

/* ---------------------------------------------------------------------
 * The form
 * ------------------------------------------------------------------- */

function tl_research_submit_form() {
	$status = isset( $_GET['tl_rs'] ) ? sanitize_key( wp_unslash( $_GET['tl_rs'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'sent' === $status ) {
		return '<div class="tl-form-done" role="status" tabindex="-1" id="tl-research-submit">' . tl_icon( 'check-circle', 28 ) . '<p>' . esc_html__( 'Thank you. Your research has been received and a confirmation has been sent to your email. The department will review it and email you when a decision is made, usually within ten working days.', 'tasued-lis' ) . '</p></div>' . tl_research_submit_script( true );
	}
	$err = array(
		'missing' => __( 'Some required fields were missing. Please check the form and try again.', 'tasued-lis' ),
		/* translators: 1: number of files 2: MB per file 3: MB in total */
		'file'    => sprintf( __( 'One of the files could not be accepted. Send up to %1$d documents (PDF, Word, PowerPoint, Excel, OpenDocument, RTF, TXT or CSV), each up to %2$d MB and %3$d MB in total. Please choose your files again.', 'tasued-lis' ), TL_SUB_MAX_FILES, TL_SUB_MAX_MB, TL_SUB_MAX_TOTAL_MB ),
		'email'   => __( 'Please enter a valid email address that can receive mail.', 'tasued-lis' ),
		'busy'    => __( 'Please wait a minute before sending another submission.', 'tasued-lis' ),
		'daily'   => __( 'Too many submissions have been sent from this connection or email address today. Please try again tomorrow, or email the department.', 'tasued-lis' ),
		'check'   => __( 'The answer to the check question was not correct. Please try again.', 'tasued-lis' ),
		'robot'   => __( 'We could not confirm that this was sent by a person. Please make sure JavaScript is turned on in your browser, reload the page and try again.', 'tasued-lis' ),
		'expired' => __( 'The form was open for too long and has expired. Please send it again.', 'tasued-lis' ),
		'spam'    => __( 'Your submission looks like spam (for example, it has too many web links). Please remove the extra links and try again.', 'tasued-lis' ),
		'dupe'    => __( 'You have already sent this research and it is waiting for review. You will get an email when a decision is made.', 'tasued-lis' ),
		'error'   => __( 'Your submission could not be saved. Please try again.', 'tasued-lis' ),
	);
	$out = '';
	if ( isset( $err[ $status ] ) ) {
		$out .= '<div class="tl-form-error" role="alert">' . tl_icon( 'info', 18 ) . '<p>' . esc_html( $err[ $status ] ) . ( 'dupe' !== $status ? ' ' . esc_html__( 'Your typed answers have been kept; files must be chosen again.', 'tasued-lis' ) : '' ) . '</p></div>';
	}
	$f = function ( $name, $label, $type = 'text', $req = false, $opts = array(), $help = '', $wide = false ) {
		$id   = 'tl-rs-' . $name;
		$lab  = esc_html( $label ) . ( $req ? ' <span class="tl-req" aria-hidden="true">*</span>' : '' );
		$attr = ' id="' . esc_attr( $id ) . '" name="rs[' . esc_attr( $name ) . ']"' . ( $req ? ' required' : '' ) . ( $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' );
		$h    = '<div class="tl-field' . ( $wide || in_array( $type, array( 'textarea', 'checkbox', 'checkboxes', 'file' ), true ) ? ' tl-field--wide' : '' ) . ' tl-field--' . esc_attr( $type ) . '">';
		switch ( $type ) {
			case 'textarea':
				$h .= '<label for="' . esc_attr( $id ) . '">' . $lab . '</label><textarea' . $attr . ' rows="' . ( 'abstract' === $name ? 9 : 4 ) . '"></textarea>';
				break;
			case 'select':
				$h .= '<label for="' . esc_attr( $id ) . '">' . $lab . '</label><select' . $attr . '><option value="">' . esc_html__( 'Choose…', 'tasued-lis' ) . '</option>';
				foreach ( $opts as $o ) {
					$h .= '<option>' . esc_html( $o ) . '</option>';
				}
				$h .= '</select>';
				break;
			case 'checkboxes':
				$h .= '<fieldset><legend>' . $lab . '</legend><div class="tl-checks">';
				foreach ( $opts as $o ) {
					$h .= '<label class="tl-check"><input type="checkbox" name="rs[' . esc_attr( $name ) . '][]" value="' . esc_attr( $o ) . '"><span>' . esc_html( $o ) . '</span></label>';
				}
				$h .= '</div></fieldset>';
				break;
			case 'checkbox':
				$h .= '<label class="tl-check" for="' . esc_attr( $id ) . '"><input type="checkbox" value="1"' . $attr . '><span>' . $lab . '</span></label>';
				break;
			case 'file':
				$accept = implode( ',', array_map( function ( $e ) { return '.' . $e; }, array_keys( tl_sub_file_types() ) ) );
				$h     .= '<label for="' . esc_attr( $id ) . '">' . $lab . '</label><input type="file" multiple accept="' . esc_attr( $accept ) . '" id="' . esc_attr( $id ) . '" name="rs_files[]"' . ( $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' ) . ' data-max="' . (int) TL_SUB_MAX_FILES . '" data-each="' . (int) TL_SUB_MAX_MB . '" data-total="' . (int) TL_SUB_MAX_TOTAL_MB . '"><ul class="tl-rs__files" aria-live="polite"></ul>';
				break;
			default:
				$h .= '<label for="' . esc_attr( $id ) . '">' . $lab . '</label><input type="' . esc_attr( $type ) . '"' . $attr . ( 'email' === $type ? ' autocomplete="email"' : ( 'name' === $name ? ' autocomplete="name"' : '' ) ) . '>';
		}
		if ( $help ) {
			$h .= '<p class="tl-field__help" id="' . esc_attr( $id ) . '-help">' . esc_html( $help ) . '</p>';
		}
		return $h . '</div>';
	};
	$areas  = wp_list_pluck( tl_terms( 'tl_area' ), 'name' );
	$levels = wp_list_pluck( tl_terms( 'tl_level' ), 'name' );

	$out .= '<form class="tl-form tl-rs" id="tl-research-submit" method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	// Anti-robot: a signed start time and check question, plus a key that only the page's script fills in.
	$t   = time();
	$qa  = wp_rand( 2, 9 );
	$qb  = wp_rand( 1, 9 );
	$out .= '<input type="hidden" name="action" value="tl_research_submit"><input type="hidden" name="back" value="' . esc_url( get_permalink() ) . '"><input type="hidden" name="tl_t" value="' . esc_attr( $t ) . '"><input type="hidden" name="tl_sig" value="' . esc_attr( tl_sub_sig( $t, $qa + $qb ) ) . '"><input type="hidden" name="tl_js" value="" data-k="' . esc_attr( strrev( tl_sub_js_key( $t ) ) ) . '">' . wp_nonce_field( 'tl_research_submit', 'tl_rs_nonce', false, false );
	$out .= '<div class="tl-hp" aria-hidden="true"><label>' . esc_html__( 'Leave this empty', 'tasued-lis' ) . '<input type="text" name="tl_website" tabindex="-1" autocomplete="off"></label></div>';

	$out .= '<fieldset class="tl-rs__group"><legend>' . esc_html__( '1. About you', 'tasued-lis' ) . '</legend><div class="tl-form__grid">';
	$out .= $f( 'name', __( 'Full name', 'tasued-lis' ), 'text', true, array(), __( 'As it should appear on the record. Surname first is best for citations, e.g. Bello, Adeola O.', 'tasued-lis' ) );
	$out .= $f( 'email', __( 'Email address', 'tasued-lis' ), 'email', true, array(), __( 'We will send the review decision here.', 'tasued-lis' ) );
	$out .= $f( 'phone', __( 'Phone or WhatsApp (optional)', 'tasued-lis' ), 'tel' );
	$out .= $f( 'role', __( 'You are', 'tasued-lis' ), 'select', true, array( __( 'A current student', 'tasued-lis' ), __( 'An alumnus of the department', 'tasued-lis' ), __( 'A lecturer or staff member', 'tasued-lis' ), __( 'A researcher from another institution', 'tasued-lis' ) ) );
	$out .= $f( 'matric', __( 'Matric or staff number (if any)', 'tasued-lis' ) );
	$out .= $f( 'orcid', __( 'ORCID iD (optional)', 'tasued-lis' ), 'text', false, array(), __( 'e.g. 0000-0002-1825-0097', 'tasued-lis' ) );
	$out .= '</div></fieldset>';

	$out .= '<fieldset class="tl-rs__group"><legend>' . esc_html__( '2. The research', 'tasued-lis' ) . '</legend><div class="tl-form__grid">';
	$out .= $f( 'title', __( 'Title of the research', 'tasued-lis' ), 'text', true, array(), '', true );
	$out .= $f( 'type', __( 'Type', 'tasued-lis' ), 'select', true, tl_sub_types() );
	$out .= $f( 'year', __( 'Year completed', 'tasued-lis' ), 'number', true, array(), __( 'e.g. 2026', 'tasued-lis' ) );
	if ( $levels ) {
		$out .= $f( 'level', __( 'Programme level', 'tasued-lis' ), 'select', false, $levels );
	}
	$out .= $f( 'supervisor', __( 'Supervisor(s)', 'tasued-lis' ), 'text', false, array(), __( 'Title and name, e.g. Dr. T. A. Osisanwo', 'tasued-lis' ) );
	$out .= $f( 'co_authors', __( 'Other authors (one per line, optional)', 'tasued-lis' ), 'textarea' );
	$out .= $f( 'abstract', __( 'Abstract', 'tasued-lis' ), 'textarea', true, array(), __( 'Paste the abstract (about 150–350 words): purpose, method, main findings and conclusion.', 'tasued-lis' ) );
	$out .= $f( 'keywords', __( 'Keywords', 'tasued-lis' ), 'text', true, array(), __( '3 to 6 keywords separated by commas.', 'tasued-lis' ), true );
	$out .= '<div class="tl-field tl-field--wide tl-field--checkboxes"><fieldset><legend>' . esc_html__( 'Research areas (tick all that apply)', 'tasued-lis' ) . '</legend><div class="tl-checks">';
	foreach ( $areas as $o ) {
		$out .= '<label class="tl-check"><input type="checkbox" name="rs[areas][]" value="' . esc_attr( $o ) . '"><span>' . esc_html( $o ) . '</span></label>';
	}
	$out .= '<label class="tl-check"><input type="checkbox" name="rs[areas][]" value="__other" id="tl-rs-areas-other-tick" aria-controls="tl-rs-areas-other-box"><span>' . esc_html__( 'Other (type your own)', 'tasued-lis' ) . '</span></label>';
	$out .= '</div></fieldset>';
	$out .= '<div class="tl-rs__other" id="tl-rs-areas-other-box"><label for="tl-rs-areas_other">' . esc_html__( 'Your research area(s)', 'tasued-lis' ) . '</label><input type="text" id="tl-rs-areas_other" name="rs[areas_other]" maxlength="200" aria-describedby="tl-rs-areas_other-help"><p class="tl-field__help" id="tl-rs-areas_other-help">' . esc_html__( 'Up to three, separated by commas, e.g. Indigenous knowledge systems, Library automation', 'tasued-lis' ) . '</p></div>';
	$out .= '</div></fieldset>';

	$out .= '<fieldset class="tl-rs__group"><legend>' . esc_html__( '3. Full text and access', 'tasued-lis' ) . '</legend><div class="tl-form__grid">';
	/* translators: %d: MB */
	/* translators: 1: number of files 2: MB per file 3: MB in total */
	$out .= $f( 'file', __( 'Files: full text and supporting documents (optional)', 'tasued-lis' ), 'file', false, array(), sprintf( __( 'Choose up to %1$d files at once (hold Ctrl or Cmd, or tap several on a phone): PDF, Word (DOC, DOCX), PowerPoint, Excel, OpenDocument, RTF, TXT or CSV. Each up to %2$d MB, %3$d MB in total. A PDF of the full text is best; add questionnaires, data or slides as extra files. Remove signatures, phone numbers and other personal data first.', 'tasued-lis' ), TL_SUB_MAX_FILES, TL_SUB_MAX_MB, TL_SUB_MAX_TOTAL_MB ) );
	$out .= $f( 'link', __( 'Or a link to where it is already published (optional)', 'tasued-lis' ), 'url', false, array(), __( 'Journal, university repository, ResearchGate or Google Drive (set to “anyone with the link”).', 'tasued-lis' ), true );
	$out .= $f( 'access', __( 'How should the full text be shared?', 'tasued-lis' ), 'select', true, array( __( 'Open access: anyone can download it', 'tasued-lis' ), __( 'Show the abstract only; share the full text on request', 'tasued-lis' ), __( 'Embargo: release the full text after a date', 'tasued-lis' ) ) );
	$out .= $f( 'embargo', __( 'Embargo end date (if embargoed)', 'tasued-lis' ), 'date' );
	$out .= $f( 'licence', __( 'Licence', 'tasued-lis' ), 'select', true, array( 'All rights reserved', 'CC BY 4.0', 'CC BY-NC 4.0', 'CC BY-NC-ND 4.0' ), __( 'Not sure? “All rights reserved” keeps every right with you.', 'tasued-lis' ) );
	$out .= $f( 'note', __( 'Anything else the department should know? (optional)', 'tasued-lis' ), 'textarea' );
	$out .= '</div></fieldset>';

	$out .= '<fieldset class="tl-rs__group"><legend>' . esc_html__( '4. Declarations', 'tasued-lis' ) . '</legend><div class="tl-form__grid">';
	$out .= $f( 'own', __( 'I am an author of this work, or I have the authors’ permission to submit it.', 'tasued-lis' ), 'checkbox', true );
	$out .= $f( 'approved', __( 'The work has been examined or approved (for example, defended, graded or accepted for publication), or my supervisor agrees to it being shared.', 'tasued-lis' ), 'checkbox', true );
	$out .= $f( 'rights', __( 'Sharing it does not break any copyright, publisher agreement or confidentiality, and personal data about participants has been removed.', 'tasued-lis' ), 'checkbox', true );
	$out .= $f( 'privacy', __( 'The department may store my details to review this submission and contact me, in line with the Nigeria Data Protection Act 2023.', 'tasued-lis' ), 'checkbox', true );
	/* translators: 1, 2: numbers */
	$out .= '<div class="tl-field tl-rs__human"><label for="tl-rs-human">' . esc_html( sprintf( __( 'Check question: what is %1$d plus %2$d?', 'tasued-lis' ), $qa, $qb ) ) . ' <span class="tl-req" aria-hidden="true">*</span></label><input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="2" id="tl-rs-human" name="tl_human" required autocomplete="off" aria-describedby="tl-rs-human-help"><p class="tl-field__help" id="tl-rs-human-help">' . esc_html__( 'Answer in numbers. This keeps robots out.', 'tasued-lis' ) . '</p></div>';
	$out .= '</div></fieldset>';

	$out .= '<p class="tl-form__note">' . esc_html__( 'Fields marked * are required. Submitting does not guarantee publication: the department checks every record for quality, permission and accuracy, and may edit the record’s formatting.', 'tasued-lis' ) . '</p>';
	$out .= '<noscript><p class="tl-form-error">' . esc_html__( 'Please turn on JavaScript in your browser to send this form.', 'tasued-lis' ) . '</p></noscript>';
	$out .= '<button class="tl-btn tl-btn--primary" type="submit">' . esc_html__( 'Submit for review', 'tasued-lis' ) . tl_icon( 'arrow-right', 16 ) . '</button></form>';
	$out .= tl_research_submit_script( 'sent' === $status );
	return $out;
}
add_shortcode( 'tl_research_submit', 'tl_research_submit_form' );

/**
 * Form behaviour: the "Other" area box, the chosen-files list with size checks, the robot key
 * (set only after a real keypress, tap or click), and keeping typed answers if the page reloads with an error.
 */
function tl_research_submit_script( $sent = false ) {
	if ( $sent ) {
		return '<script>try{sessionStorage.removeItem("tl_rs_form");}catch(e){}</script>';
	}
	$msg = array(
		/* translators: %d: number */
		'max'   => sprintf( __( 'Please choose no more than %d files.', 'tasued-lis' ), TL_SUB_MAX_FILES ),
		/* translators: %d: MB */
		'each'  => sprintf( __( 'is larger than %d MB.', 'tasued-lis' ), TL_SUB_MAX_MB ),
		/* translators: %d: MB */
		'total' => sprintf( __( 'The files add up to more than %d MB.', 'tasued-lis' ), TL_SUB_MAX_TOTAL_MB ),
		'type'  => __( 'is not an accepted document type.', 'tasued-lis' ),
		'busy'  => __( 'Sending… please wait', 'tasued-lis' ),
		'exts'  => array_keys( tl_sub_file_types() ),
	);
	ob_start();
	?>
<script>
(function(){
var f=document.getElementById('tl-research-submit');if(!f||f.tagName!=='FORM')return;
var M=<?php echo wp_json_encode( $msg ); ?>,K='tl_rs_form',js=f.querySelector('[name="tl_js"]');
function arm(e){if(e&&e.isTrusted===false)return;js.value=js.getAttribute('data-k').split('').reverse().join('');}
['pointerdown','keydown','touchstart'].forEach(function(t){f.addEventListener(t,arm,{once:true,passive:true});});
// "Other" research area.
var tick=document.getElementById('tl-rs-areas-other-tick'),box=document.getElementById('tl-rs-areas-other-box'),other=document.getElementById('tl-rs-areas_other');
function syncOther(){box.hidden=!tick.checked;other.required=tick.checked;if(!tick.checked)other.value='';}
// Keep typed answers (not files) in this browser tab until the form is sent.
var fields=f.querySelectorAll('input[name^="rs["],select[name^="rs["],textarea[name^="rs["]');
try{var saved=JSON.parse(sessionStorage.getItem(K)||'{}');fields.forEach(function(el){var k=el.name+(el.type==='checkbox'?'='+el.value:'');if(!(k in saved))return;if(el.type==='checkbox')el.checked=!!saved[k];else el.value=saved[k];});}catch(e){}
function save(){var o={};fields.forEach(function(el){if(el.type==='checkbox')o[el.name+'='+el.value]=el.checked;else o[el.name]=el.value;});try{sessionStorage.setItem(K,JSON.stringify(o));}catch(e){}}
f.addEventListener('input',save);f.addEventListener('change',save);
tick.addEventListener('change',syncOther);syncOther();
// Files: list them and check count, type and size before uploading.
var fi=f.querySelector('input[type="file"]'),list=f.querySelector('.tl-rs__files');
function mb(b){return b>=1048576?(b/1048576).toFixed(1)+' MB':Math.max(1,Math.round(b/1024))+' KB';}
fi.addEventListener('change',function(){
	var err='',tot=0;list.innerHTML='';
	Array.prototype.forEach.call(fi.files,function(x){
		var ext=(x.name.split('.').pop()||'').toLowerCase(),li=document.createElement('li');tot+=x.size;
		li.textContent=x.name+' ('+mb(x.size)+')';
		if(M.exts.indexOf(ext)<0){err=err||x.name+' '+M.type;li.className='is-bad';}
		else if(x.size><?php echo (int) TL_SUB_MAX_MB; ?>*1048576){err=err||x.name+' '+M.each;li.className='is-bad';}
		list.appendChild(li);
	});
	if(fi.files.length><?php echo (int) TL_SUB_MAX_FILES; ?>)err=M.max;else if(tot><?php echo (int) TL_SUB_MAX_TOTAL_MB; ?>*1048576)err=err||M.total;
	fi.setCustomValidity(err);if(err)fi.reportValidity();
});
f.addEventListener('submit',function(e){
	if(e.isTrusted!==false&&!js.value)arm();
	var b=f.querySelector('button[type="submit"]');setTimeout(function(){b.disabled=true;b.firstChild.textContent=M.busy;},0);
});
})();
</script>
	<?php
	return ob_get_clean();
}

/* ---------------------------------------------------------------------
 * Receiving a submission
 * ------------------------------------------------------------------- */

function tl_research_submit_handle() {
	$back = isset( $_POST['back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['back'] ) ), home_url( '/' ) ) : home_url( '/' );
	$go   = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'tl_rs', $code, remove_query_arg( 'tl_rs', $back ) ) . '#tl-research-submit' );
		exit;
	};
	if ( ! isset( $_POST['tl_rs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_rs_nonce'] ) ), 'tl_research_submit' ) ) {
		$go( 'error' );
	}
	// Robots. Obvious ones (hidden field filled, robot browser, sent faster than a person could
	// type) are told "sent" so they learn nothing; people who trip a check get a clear message.
	$t   = isset( $_POST['tl_t'] ) ? (int) $_POST['tl_t'] : 0;
	$sig = isset( $_POST['tl_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['tl_sig'] ) ) : '';
	$ans = isset( $_POST['tl_human'] ) ? (int) preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['tl_human'] ) ) ) : -1;
	$js  = isset( $_POST['tl_js'] ) ? sanitize_text_field( wp_unslash( $_POST['tl_js'] ) ) : '';
	if ( ! empty( $_POST['tl_website'] ) || tl_is_bot() || ( time() - $t ) < 8 ) {
		tl_sub_blocked( 'trap' );
		$go( 'sent' );
	}
	if ( ! $t || ! $sig ) {
		tl_sub_blocked( 'tampered' );
		$go( 'robot' );
	}
	if ( time() - $t > 12 * HOUR_IN_SECONDS ) {
		$go( 'expired' );
	}
	if ( ! hash_equals( tl_sub_js_key( $t ), $js ) ) {
		tl_sub_blocked( 'no-script' );
		$go( 'robot' );
	}
	if ( ! hash_equals( tl_sub_sig( $t, $ans ), $sig ) ) {
		tl_sub_blocked( 'wrong-answer' );
		$go( 'check' );
	}
	// One submission a minute and five a day from each connection.
	$ip_key  = 'tl_rs_' . md5( tl_sec_ip() );
	$day_key = 'tl_rsd_' . md5( tl_sec_ip() );
	if ( get_transient( $ip_key ) ) {
		$go( 'busy' );
	}
	if ( (int) get_transient( $day_key ) >= 5 ) {
		$go( 'daily' );
	}
	$in  = isset( $_POST['rs'] ) && is_array( $_POST['rs'] ) ? wp_unslash( $_POST['rs'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$txt = function ( $k ) use ( $in ) {
		return isset( $in[ $k ] ) && ! is_array( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '';
	};
	$area = function ( $k ) use ( $in ) {
		return isset( $in[ $k ] ) && ! is_array( $in[ $k ] ) ? sanitize_textarea_field( $in[ $k ] ) : '';
	};
	$d = array(
		'name'       => $txt( 'name' ),
		'email'      => sanitize_email( $txt( 'email' ) ),
		'phone'      => $txt( 'phone' ),
		'role'       => $txt( 'role' ),
		'matric'     => $txt( 'matric' ),
		'orcid'      => $txt( 'orcid' ),
		'title'      => $txt( 'title' ),
		'type'       => $txt( 'type' ),
		'year'       => preg_replace( '/\D/', '', $txt( 'year' ) ),
		'level'      => $txt( 'level' ),
		'supervisor' => $txt( 'supervisor' ),
		'co_authors' => $area( 'co_authors' ),
		'abstract'   => $area( 'abstract' ),
		'keywords'   => $txt( 'keywords' ),
		'areas'      => isset( $in['areas'] ) ? array_values( array_intersect( array_map( 'sanitize_text_field', (array) $in['areas'] ), wp_list_pluck( tl_terms( 'tl_area' ), 'name' ) ) ) : array(),
		'areas_new'  => isset( $in['areas'] ) && in_array( '__other', (array) $in['areas'], true ) ? implode( ', ', array_slice( array_filter( array_map( function ( $a ) { return mb_substr( trim( $a ), 0, 60 ); }, explode( ',', $txt( 'areas_other' ) ) ) ), 0, 3 ) ) : '',
		'link'       => isset( $in['link'] ) ? esc_url_raw( trim( (string) $in['link'] ) ) : '',
		'access'     => $txt( 'access' ),
		'embargo'    => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $txt( 'embargo' ) ) ? $txt( 'embargo' ) : '',
		'licence'    => in_array( $txt( 'licence' ), array( 'All rights reserved', 'CC BY 4.0', 'CC BY-NC 4.0', 'CC BY-NC-ND 4.0' ), true ) ? $txt( 'licence' ) : 'All rights reserved',
		'note'       => $area( 'note' ),
	);
	foreach ( array( 'name', 'email', 'role', 'title', 'type', 'year', 'abstract', 'keywords', 'access' ) as $k ) {
		if ( '' === $d[ $k ] ) {
			$go( 'missing' );
		}
	}
	foreach ( array( 'own', 'approved', 'rights', 'privacy' ) as $k ) {
		if ( empty( $in[ $k ] ) ) {
			$go( 'missing' );
		}
	}
	$domain = substr( strrchr( $d['email'], '@' ), 1 );
	if ( ! is_email( $d['email'] ) || ( function_exists( 'checkdnsrr' ) && ! checkdnsrr( $domain, 'MX' ) && ! checkdnsrr( $domain, 'A' ) ) ) {
		$go( 'email' );
	}
	if ( ! in_array( $d['type'], tl_sub_types(), true ) ) {
		$d['type'] = 'Other research';
	}
	// Link spam: a real abstract or note rarely needs more than a couple of web addresses.
	if ( preg_match_all( '#https?://|www\.#i', $d['abstract'] . ' ' . $d['note'] . ' ' . $d['title'] . ' ' . $d['co_authors'] ) > 3 ) {
		tl_sub_blocked( 'links' );
		$go( 'spam' );
	}
	// Three submissions a day per email address, and no repeats of one still waiting.
	$mine = get_posts( array( 'post_type' => 'tl_research', 'post_status' => array( 'pending', 'draft', 'publish' ), 'meta_key' => '_tl_sub_email', 'meta_value' => $d['email'], 'date_query' => array( array( 'after' => '1 day ago' ) ), 'fields' => 'ids', 'numberposts' => 5 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( count( $mine ) >= 3 ) {
		$go( 'daily' );
	}
	$dupe = get_posts( array( 'post_type' => 'tl_research', 'post_status' => 'pending', 'title' => wp_strip_all_tags( $d['title'] ), 'meta_key' => '_tl_sub_email', 'meta_value' => $d['email'], 'fields' => 'ids', 'numberposts' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $dupe ) {
		$go( 'dupe' );
	}

	// Optional files (several allowed), each checked by size, name and content.
	$files = array();
	if ( isset( $_FILES['rs_files']['name'] ) && is_array( $_FILES['rs_files']['name'] ) ) {
		$total = 0;
		foreach ( array_keys( $_FILES['rs_files']['name'] ) as $i ) {
			$err = (int) $_FILES['rs_files']['error'][ $i ];
			if ( UPLOAD_ERR_NO_FILE === $err ) {
				continue;
			}
			$name = sanitize_file_name( wp_unslash( $_FILES['rs_files']['name'][ $i ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$size = (int) $_FILES['rs_files']['size'][ $i ];
			$tmp  = (string) $_FILES['rs_files']['tmp_name'][ $i ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$ext  = UPLOAD_ERR_OK === $err ? tl_sub_file_ok( $tmp, $name, $size ) : '';
			$total += $size;
			if ( ! $ext ) {
				$go( 'file' );
			}
			$files[] = array( 'name' => $name, 'orig' => $name, 'type' => tl_sub_file_types()[ $ext ][0], 'tmp_name' => $tmp, 'error' => 0, 'size' => $size, 'ext' => $ext );
		}
		if ( count( $files ) > TL_SUB_MAX_FILES || $total > TL_SUB_MAX_TOTAL_MB * MB_IN_BYTES ) {
			$go( 'file' );
		}
	}
	$has_file = (bool) $files;

	$access = 0 === strpos( $d['access'], 'Open' ) ? 'Open access' : ( 0 === strpos( $d['access'], 'Embargo' ) ? 'Embargoed' : 'Restricted (on request)' );
	$type   = in_array( $d['type'], array( 'Undergraduate project', "Master's dissertation", 'PhD thesis', 'SIWES report' ), true ) ? $d['type'] : 'Undergraduate project';
	$post   = wp_insert_post(
		array(
			'post_type'   => 'tl_research',
			'post_status' => 'pending',
			'post_title'  => wp_strip_all_tags( $d['title'] ),
			'post_author' => 0,
		),
		true
	);
	if ( is_wp_error( $post ) || ! $post ) {
		$go( 'error' );
	}
	$meta = array(
		'researcher'    => $d['name'],
		'co_authors'    => $d['co_authors'],
		'research_type' => $type,
		'year'          => $d['year'],
		'status'        => 'Completed',
		'abstract'      => $d['abstract'],
		'keywords'      => implode( "\n", array_filter( array_map( 'trim', explode( ',', $d['keywords'] ) ) ) ),
		'link'          => $d['link'],
		'access'        => $access,
		'embargo'       => $d['embargo'],
		'licence'       => $d['licence'],
		'consent'       => '1',
		// Submission details (not shown publicly).
		'sub'           => '1',
		'sub_name'      => $d['name'],
		'sub_email'     => $d['email'],
		'sub_phone'     => $d['phone'],
		'sub_role'      => $d['role'],
		'sub_matric'    => $d['matric'],
		'sub_orcid'     => $d['orcid'],
		'sub_type'      => $d['type'],
		'sub_supervisor'=> $d['supervisor'],
		'sub_note'      => $d['note'],
		'sub_areas_new' => $d['areas_new'],
		'sub_date'      => current_time( 'mysql' ),
		'sub_status'    => 'pending',
		'sub_ip'        => wp_hash( tl_sec_ip() ),
	);
	foreach ( $meta as $k => $v ) {
		if ( '' !== $v ) {
			update_post_meta( $post, '_tl_' . $k, $v );
		}
	}
	if ( $d['areas'] ) {
		wp_set_object_terms( $post, $d['areas'], 'tl_area' );
	}
	if ( $d['level'] ) {
		wp_set_object_terms( $post, array( $d['level'] ), 'tl_level' );
	}
	// Save the files under unguessable names, then move them to the private folder until the record is approved.
	$saved = array();
	if ( $has_file ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$mimes = array_map( function ( $t ) { return $t[0]; }, tl_sub_file_types() );
		$base  = substr( sanitize_title( $d['title'] ), 0, 50 );
		foreach ( $files as $n => $file ) {
			$_FILES['tl_rs_one'] = array_merge( $file, array( 'name' => $base . '-' . ( $n + 1 ) . '-' . strtolower( wp_generate_password( 8, false, false ) ) . '.' . $file['ext'] ) );
			$att = media_handle_upload( 'tl_rs_one', $post, array( 'post_title' => $file['orig'] ), array( 'test_form' => false, 'test_type' => true, 'mimes' => $mimes ) );
			if ( ! is_wp_error( $att ) ) {
				tl_protect_attachment( $att );
				$saved[ $n ] = $att;
			}
		}
		unset( $_FILES['tl_rs_one'] );
		if ( $saved ) {
			update_post_meta( $post, '_tl_sub_files', array_values( $saved ) );
			// The main (downloadable) file is the first PDF, or the first file if there is no PDF.
			$main = reset( $saved );
			foreach ( $saved as $n => $att ) {
				if ( 'pdf' === $files[ $n ]['ext'] ) {
					$main = $att;
					break;
				}
			}
			update_post_meta( $post, '_tl_file', $main );
		}
	}
	$has_file = (bool) $saved;
	$file_names = implode( ', ', array_map( function ( $n ) use ( $files ) { return $files[ $n ]['orig']; }, array_keys( $saved ) ) );
	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );
	set_transient( $day_key, (int) get_transient( $day_key ) + 1, DAY_IN_SECONDS );
	tl_sec_log( 'research-submitted', $d['title'] );

	// Email the department.
	$review = admin_url( 'post.php?post=' . $post . '&action=edit' );
	$lines  = array(
		__( 'A new research submission is waiting for review.', 'tasued-lis' ),
		'',
		__( 'Title:', 'tasued-lis' ) . ' ' . $d['title'],
		__( 'Type:', 'tasued-lis' ) . ' ' . $d['type'] . ', ' . $d['year'],
		__( 'Submitted by:', 'tasued-lis' ) . ' ' . $d['name'] . ' (' . $d['role'] . ')',
		__( 'Email:', 'tasued-lis' ) . ' ' . $d['email'] . ( $d['phone'] ? ' · ' . $d['phone'] : '' ),
		__( 'Supervisor:', 'tasued-lis' ) . ' ' . ( $d['supervisor'] ? $d['supervisor'] : '-' ),
		__( 'Research areas:', 'tasued-lis' ) . ' ' . ( $d['areas'] ? implode( ', ', $d['areas'] ) : '-' ) . ( $d['areas_new'] ? ' · ' . __( 'new, suggested:', 'tasued-lis' ) . ' ' . $d['areas_new'] : '' ),
		/* translators: %d: number of files */
		__( 'Files:', 'tasued-lis' ) . ' ' . ( $has_file ? sprintf( _n( '%d file, kept private until approved', '%d files, kept private until approved', count( $saved ), 'tasued-lis' ), count( $saved ) ) . ' (' . $file_names . ')' : __( 'none', 'tasued-lis' ) ),
		__( 'Link:', 'tasued-lis' ) . ' ' . ( $d['link'] ? $d['link'] : '-' ) . ' · ' . $access,
		'',
		__( 'Review, approve or decline it here:', 'tasued-lis' ),
		$review,
	);
	wp_mail( tl_opt( 'email' ), '[' . tl_opt( 'short_name' ) . '] ' . __( 'New research submission:', 'tasued-lis' ) . ' ' . $d['title'], implode( "\n", $lines ), array( 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>' ) );

	// Receipt to the submitter.
	wp_mail(
		$d['email'],
		'[' . tl_opt( 'short_name' ) . '] ' . __( 'We received your research submission', 'tasued-lis' ),
		sprintf(
			/* translators: 1: name 2: title 3: department 4: university 5: files line */
			__( "Dear %1\$s,\n\nThank you for submitting \"%2\$s\" to the research repository of the %3\$s.\n\n%5\$sWhat happens next:\n1. The department checks the record for quality, permission and accuracy.\n2. You will receive an email when it is approved and published, or if it cannot be featured, with the reason.\n3. Reviews usually take up to ten working days.\n\nIf you need to correct anything, simply reply to this email.\n\nKind regards,\n%3\$s\n%4\$s", 'tasued-lis' ),
			$d['name'],
			$d['title'],
			tl_opt( 'department' ),
			tl_opt( 'university' ),
			/* translators: %s: file names */
			$has_file ? sprintf( __( "Files received: %s\n\n", 'tasued-lis' ), $file_names ) : ''
		),
		array( 'Reply-To: ' . tl_opt( 'department' ) . ' <' . tl_opt( 'email' ) . '>' )
	);
	$go( 'sent' );
}
add_action( 'admin_post_tl_research_submit', 'tl_research_submit_handle' );
add_action( 'admin_post_nopriv_tl_research_submit', 'tl_research_submit_handle' );

/* ---------------------------------------------------------------------
 * Review in the admin
 * ------------------------------------------------------------------- */

add_action(
	'add_meta_boxes_tl_research',
	function ( $post ) {
		if ( ! tl_meta( 'sub', $post->ID ) ) {
			return;
		}
		add_meta_box( 'tl_sub_review', __( 'Submission review', 'tasued-lis' ), 'tl_sub_review_box', 'tl_research', 'side', 'high' );
		add_meta_box( 'tl_sub_details', __( 'Submitted by', 'tasued-lis' ), 'tl_sub_details_box', 'tl_research', 'normal', 'high' );
	}
);

function tl_sub_status_label( $id ) {
	$s = tl_meta( 'sub_status', $id );
	return array(
		'pending'  => __( 'Waiting for review', 'tasued-lis' ),
		'approved' => __( 'Approved and published', 'tasued-lis' ),
		'rejected' => __( 'Declined', 'tasued-lis' ),
	)[ $s ? $s : 'pending' ];
}

function tl_sub_details_box( $post ) {
	$rows = array(
		'sub_name'       => __( 'Name', 'tasued-lis' ),
		'sub_email'      => __( 'Email', 'tasued-lis' ),
		'sub_phone'      => __( 'Phone', 'tasued-lis' ),
		'sub_role'       => __( 'Role', 'tasued-lis' ),
		'sub_matric'     => __( 'Matric / staff number', 'tasued-lis' ),
		'sub_orcid'      => __( 'ORCID iD', 'tasued-lis' ),
		'sub_type'       => __( 'Type given', 'tasued-lis' ),
		'sub_supervisor' => __( 'Supervisor(s) named', 'tasued-lis' ),
		'sub_note'       => __( 'Note from the submitter', 'tasued-lis' ),
		'sub_areas_new'  => __( 'New research areas suggested', 'tasued-lis' ),
		'sub_date'       => __( 'Submitted on', 'tasued-lis' ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $k => $label ) {
		$v = (string) tl_meta( $k, $post->ID );
		if ( '' === $v ) {
			continue;
		}
		echo '<tr><th style="width:28%">' . esc_html( $label ) . '</th><td>' . ( 'sub_email' === $k ? '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>' : nl2br( esc_html( $v ) ) ) . '</td></tr>';
	}
	$files = array_filter( array_map( 'intval', (array) tl_meta( 'sub_files', $post->ID ) ) );
	if ( $files ) {
		$main = (int) tl_meta( 'file', $post->ID );
		echo '<tr><th>' . esc_html__( 'Files sent', 'tasued-lis' ) . '</th><td><ul style="margin:0">';
		foreach ( $files as $att ) {
			$path = get_attached_file( $att );
			if ( ! $path || ! file_exists( $path ) ) {
				continue;
			}
			$dl = wp_nonce_url( admin_url( 'admin-post.php?action=tl_sub_file&att=' . $att ), 'tl_sub_file_' . $att );
			echo '<li><a href="' . esc_url( $dl ) . '">' . esc_html( get_the_title( $att ) ) . '</a> · ' . esc_html( strtoupper( pathinfo( $path, PATHINFO_EXTENSION ) ) . ', ' . size_format( filesize( $path ), 1 ) ) . ( $att === $main ? ' · <strong>' . esc_html__( 'main download', 'tasued-lis' ) . '</strong>' : '' ) . '</li>';
		}
		echo '</ul><p class="description">' . esc_html__( 'Files are private until you approve. On approval only the main download becomes public (if access is open); the other files stay private for the department. To change the main download, pick another file in the Research details box.', 'tasued-lis' ) . '</p></td></tr>';
	}
	if ( tl_meta( 'sub_areas_new', $post->ID ) && 'approved' !== tl_meta( 'sub_status', $post->ID ) ) {
		echo '<tr><th></th><td class="description">' . esc_html__( 'The suggested research areas are added to the record (and to the list of areas) when you approve. To use an existing area instead, edit or clear this text first.', 'tasued-lis' ) . '<br><input type="text" name="tl_sub_areas_new" value="' . esc_attr( tl_meta( 'sub_areas_new', $post->ID ) ) . '" style="width:100%;margin-top:6px">' . wp_nonce_field( 'tl_sub_areas_' . $post->ID, 'tl_sub_areas_nonce', false, false ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Check the details below (abstract, keywords, file and access) and correct formatting if needed. Link the supervisor to their profile in the Research details box. Then use Approve or Decline on the right.', 'tasued-lis' ) . '</p>';
}

function tl_sub_review_box( $post ) {
	$status = tl_meta( 'sub_status', $post->ID );
	echo '<p><strong>' . esc_html__( 'Status:', 'tasued-lis' ) . '</strong> ' . esc_html( tl_sub_status_label( $post->ID ) ) . '</p>';
	if ( 'rejected' === $status && tl_meta( 'sub_reason', $post->ID ) ) {
		echo '<p><em>' . esc_html( tl_meta( 'sub_reason', $post->ID ) ) . '</em></p>';
	}
	if ( 'approved' === $status ) {
		echo '<p><a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank">' . esc_html__( 'View the published record', 'tasued-lis' ) . '</a></p>';
		return;
	}
	$url = admin_url( 'admin-post.php' );
	echo '<div class="tl-sub-actions">';
	echo '<p>' . esc_html__( 'Optional message to the submitter (included in the email):', 'tasued-lis' ) . '</p>';
	echo '<textarea id="tl-sub-msg" rows="3" style="width:100%" placeholder="' . esc_attr__( 'e.g. Congratulations! Your work is now in the repository.', 'tasued-lis' ) . '"></textarea>';
	echo '<p><button type="button" class="button button-primary button-large" style="width:100%" data-tl-sub="approve">' . esc_html__( 'Approve and publish', 'tasued-lis' ) . '</button></p>';
	echo '<hr><p>' . esc_html__( 'Reason for declining (sent to the submitter):', 'tasued-lis' ) . '</p>';
	echo '<textarea id="tl-sub-reason" rows="3" style="width:100%" placeholder="' . esc_attr__( 'e.g. Please send the version approved by your supervisor, without participants’ names.', 'tasued-lis' ) . '"></textarea>';
	echo '<p><button type="button" class="button button-large" style="width:100%;color:#b42318;border-color:#b42318" data-tl-sub="reject">' . esc_html__( 'Decline', 'tasued-lis' ) . '</button></p>';
	echo '</div>';
	// The block editor saves through the REST API, so the buttons post a small separate form.
	$nonce = wp_create_nonce( 'tl_sub_review_' . $post->ID );
	?>
<script>
document.querySelectorAll('[data-tl-sub]').forEach(function(b){b.addEventListener('click',function(){
	var act=b.getAttribute('data-tl-sub');
	if(act==='reject'&&!document.getElementById('tl-sub-reason').value.trim()){alert(<?php echo wp_json_encode( __( 'Please give a reason so the submitter knows what to do next.', 'tasued-lis' ) ); ?>);return;}
	if(!confirm(act==='approve'?<?php echo wp_json_encode( __( 'Publish this research and email the submitter?', 'tasued-lis' ) ); ?>:<?php echo wp_json_encode( __( 'Decline this submission and email the submitter?', 'tasued-lis' ) ); ?>))return;
	var go=function(){var f=document.createElement('form');f.method='post';f.action=<?php echo wp_json_encode( $url ); ?>;
	var add=function(n,v){var i=document.createElement('input');i.type='hidden';i.name=n;i.value=v;f.appendChild(i);};
	add('action','tl_sub_review');add('post',<?php echo (int) $post->ID; ?>);add('decision',act);add('_wpnonce',<?php echo wp_json_encode( $nonce ); ?>);
	add('message',document.getElementById('tl-sub-msg').value);add('reason',document.getElementById('tl-sub-reason').value);
	document.body.appendChild(f);f.submit();};
	// Save any edits in the block editor first.
	if(window.wp&&wp.data&&wp.data.dispatch('core/editor')&&wp.data.select('core/editor').isEditedPostDirty()){wp.data.dispatch('core/editor').savePost().then(go);}else{go();}
});});
</script>
	<?php
}

add_action(
	'admin_post_tl_sub_review',
	function () {
		$id = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0;
		if ( ! $id || ! current_user_can( 'publish_post', $id ) || ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'tl_sub_review_' . $id ) ) {
			wp_die( esc_html__( 'You are not allowed to review this submission.', 'tasued-lis' ) );
		}
		$decision = isset( $_POST['decision'] ) ? sanitize_key( wp_unslash( $_POST['decision'] ) ) : '';
		$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$reason   = isset( $_POST['reason'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reason'] ) ) : '';
		if ( 'approve' === $decision ) {
			update_post_meta( $id, '_tl_sub_message', $message );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) ); // Sends the approval email (see below).
		} elseif ( 'reject' === $decision ) {
			update_post_meta( $id, '_tl_sub_status', 'rejected' );
			update_post_meta( $id, '_tl_sub_reason', $reason );
			update_post_meta( $id, '_tl_sub_decided', current_time( 'mysql' ) );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
			tl_sub_email_decision( $id, 'rejected', $reason );
		}
		wp_safe_redirect( admin_url( 'post.php?post=' . $id . '&action=edit&tl_reviewed=' . $decision ) );
		exit;
	}
);

/* Publishing a submission any way (button or the normal Publish) emails the submitter once. */
add_action(
	'transition_post_status',
	function ( $new, $old, $post ) {
		if ( 'tl_research' !== $post->post_type || 'publish' !== $new || 'publish' === $old || ! tl_meta( 'sub', $post->ID ) || 'approved' === tl_meta( 'sub_status', $post->ID ) ) {
			return;
		}
		update_post_meta( $post->ID, '_tl_sub_status', 'approved' );
		update_post_meta( $post->ID, '_tl_sub_decided', current_time( 'mysql' ) );
		$new_areas = array_filter( array_map( 'trim', explode( ',', (string) tl_meta( 'sub_areas_new', $post->ID ) ) ) );
		if ( $new_areas ) {
			wp_set_object_terms( $post->ID, $new_areas, 'tl_area', true );
		}
		tl_sub_email_decision( $post->ID, 'approved', (string) tl_meta( 'sub_message', $post->ID ) );
	},
	10,
	3
);

function tl_sub_email_decision( $id, $decision, $text ) {
	$to = tl_meta( 'sub_email', $id );
	if ( ! is_email( $to ) ) {
		return;
	}
	$name  = tl_meta( 'sub_name', $id );
	$title = get_the_title( $id );
	$sign  = tl_opt( 'department' ) . "\n" . tl_opt( 'university' );
	if ( 'approved' === $decision ) {
		$subject = __( 'Your research is now published', 'tasued-lis' );
		/* translators: 1: name 2: title 3: link 4: message 5: signature */
		$body = sprintf( __( "Dear %1\$s,\n\nGood news: \"%2\$s\" has been approved and is now featured in our research repository:\n%3\$s\n\n%4\$sPlease share the link with your network. If you notice anything that needs correcting, reply to this email.\n\nCongratulations, and thank you for contributing.\n\n%5\$s", 'tasued-lis' ), $name, $title, get_permalink( $id ), $text ? $text . "\n\n" : '', $sign );
	} else {
		$subject = __( 'About your research submission', 'tasued-lis' );
		/* translators: 1: name 2: title 3: reason 4: link 5: signature */
		$body = sprintf( __( "Dear %1\$s,\n\nThank you for submitting \"%2\$s\". After review, we are unable to feature it in the repository at this time.\n\nReason:\n%3\$s\n\nYou are welcome to submit again once this has been addressed:\n%4\$s\n\nIf you have questions, reply to this email.\n\n%5\$s", 'tasued-lis' ), $name, $title, $text, tl_page_url( 'submit-research' ), $sign );
	}
	wp_mail( $to, '[' . tl_opt( 'short_name' ) . '] ' . $subject, $body, array( 'Reply-To: ' . tl_opt( 'department' ) . ' <' . tl_opt( 'email' ) . '>' ) );
	tl_sec_log( 'research-' . $decision, $title . ' → ' . $to );
}

add_action(
	'admin_notices',
	function () {
		if ( empty( $_GET['tl_reviewed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$d = sanitize_key( wp_unslash( $_GET['tl_reviewed'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( 'approve' === $d ? __( 'Approved and published. The submitter has been emailed.', 'tasued-lis' ) : __( 'Declined. The submitter has been emailed with your reason.', 'tasued-lis' ) ) . '</p></div>';
	}
);

/* List screen: a "Submission" column, a filter and a count bubble on the menu. */
add_filter(
	'manage_tl_research_posts_columns',
	function ( $cols ) {
		$cols['tl_sub'] = __( 'Submission', 'tasued-lis' );
		return $cols;
	}
);
add_action(
	'manage_tl_research_posts_custom_column',
	function ( $col, $id ) {
		if ( 'tl_sub' === $col && tl_meta( 'sub', $id ) ) {
			$s     = tl_meta( 'sub_status', $id );
			$color = 'approved' === $s ? '#157a4a' : ( 'rejected' === $s ? '#b42318' : '#8a5d00' );
			echo '<strong style="color:' . esc_attr( $color ) . '">' . esc_html( tl_sub_status_label( $id ) ) . '</strong><br><small>' . esc_html( tl_meta( 'sub_name', $id ) ) . '</small>';
		}
	},
	10,
	2
);
add_filter(
	'views_edit-tl_research',
	function ( $views ) {
		$n = count( get_posts( array( 'post_type' => 'tl_research', 'post_status' => 'pending', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_sub', 'meta_value' => '1' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$views['tl_sub'] = '<a href="' . esc_url( admin_url( 'edit.php?post_type=tl_research&post_status=pending' ) ) . '">' . esc_html__( 'Submissions to review', 'tasued-lis' ) . ' <span class="count">(' . (int) $n . ')</span></a>';
		return $views;
	}
);
add_action(
	'admin_menu',
	function () {
		global $menu;
		$n = count( get_posts( array( 'post_type' => 'tl_research', 'post_status' => 'pending', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_sub', 'meta_value' => '1' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $n || ! is_array( $menu ) ) {
			return;
		}
		foreach ( $menu as $k => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=tl_research' === $item[2] ) {
				$menu[ $k ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . $n . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

/* The suggested areas can be edited in the "Submitted by" box before approval. */
add_action(
	'save_post_tl_research',
	function ( $post_id ) {
		if ( ! isset( $_POST['tl_sub_areas_nonce'], $_POST['tl_sub_areas_new'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_sub_areas_nonce'] ) ), 'tl_sub_areas_' . $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_tl_sub_areas_new', sanitize_text_field( wp_unslash( $_POST['tl_sub_areas_new'] ) ) );
	},
	5
);

/* Staff download of a submitted file, including private ones. */
add_action(
	'admin_post_tl_sub_file',
	function () {
		$att    = isset( $_GET['att'] ) ? absint( $_GET['att'] ) : 0;
		$parent = $att ? (int) wp_get_post_parent_id( $att ) : 0;
		if ( ! $att || ! $parent || ! current_user_can( 'edit_post', $parent ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'tl_sub_file_' . $att ) || ! in_array( $att, array_map( 'intval', (array) tl_meta( 'sub_files', $parent ) ), true ) ) {
			wp_die( esc_html__( 'You are not allowed to download this file.', 'tasued-lis' ) );
		}
		$path = get_attached_file( $att );
		if ( ! $path || ! file_exists( $path ) ) {
			wp_die( esc_html__( 'The file is missing.', 'tasued-lis' ) );
		}
		$ext  = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		$name = sanitize_file_name( get_the_title( $att ) );
		if ( strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) !== $ext ) {
			$name .= '.' . $ext;
		}
		nocache_headers();
		header( 'Content-Type: application/octet-stream' );
		header( 'Content-Disposition: attachment; filename="' . $name . '"' );
		header( 'Content-Length: ' . filesize( $path ) );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

/* Deleting a submission for good also deletes the files that came with it. */
add_action(
	'before_delete_post',
	function ( $post_id ) {
		if ( 'tl_research' !== get_post_type( $post_id ) ) {
			return;
		}
		foreach ( array_map( 'intval', (array) tl_meta( 'sub_files', $post_id ) ) as $att ) {
			if ( $att && (int) wp_get_post_parent_id( $att ) === (int) $post_id ) {
				wp_delete_attachment( $att, true );
			}
		}
	}
);
