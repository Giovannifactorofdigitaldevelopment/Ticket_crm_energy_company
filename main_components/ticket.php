<?php
/*
 * ticket.php
 * Tutto il codice della pagina TICKET del CRM estratto da main071.php (COPIATO, nulla e' stato rimosso da main071.php).
 * Ogni sezione riporta le righe originali di main071.php.
 * Le sezioni "FRAMMENTI CONDIVISI" sono pezzi di funzioni/handler condivisi con altre pagine
 * (resize finestra, click sidebar, ecc.) che contengono codice ticket: sono inclusi in un tag inerte.
 * NB: $conn (PDO) va creato come in main071.php (righe 236-252): le credenziali DB non sono state copiate.
 */

// ---- Query tabella Tickets (main071.php righe 318-342) ----
try {
// Query per tabella risultati da Ticket
   $stmtTicket = $conn->prepare(   "SELECT 
            ID,
			titolo_ticket,
			descrizione_ticket,
			data,
			remind_data,
			stato,
			destinazione,
			destinatari,
			gravita,
			risposte,
			mail_reminder,
			chiusura
            FROM Tickets");
    $stmtTicket->execute();
    $TicketRows = [];
    foreach($stmtTicket->fetchAll() as $k=>$v) {
        $TicketRows[] = [
            $v['ID'], $v['titolo_ticket'], $v['descrizione_ticket'], $v['data'], $v['remind_data'],
            $v['stato'], $v['destinazione'], $v['destinatari'], $v['gravita'], $v['risposte'],
            $v['mail_reminder'], $v['chiusura']
        ];
    }
    echo "<script>Ticket = " . json_encode($TicketRows) . ";</script>";
} catch (PDOException $e) {
    error_log("Errore query Tickets: " . $e->getMessage());
}
?>
<script>
/* ===== VARIABILI GLOBALI TICKET (main071.php righe 182,188-195,204-205) ===== */
	var ticket_new = 0;
	var gravita_attiva = null;
	var contatore_risposte = 0;
	var gravity_icon_colors = {
		info_icon: "#ffd400",
		alert_icon: "#ff8c00",
		fire_icon: "#e60000",
		special_spanner_icon: "#00b4d8"
	};
	var aperta_dropdown_destinatari_ticket = 0;
	var aperta_lista_destinatari_chat = 0;
</script>

<!-- ===== SIDEBAR: voce TICKET (main071.php righe 696-702) ===== -->
		<div id="sidebar_ticket" class="sidebar_line_item">
			<div id="icon_ticket" class="sidebar_line_item_icon"style="background-position: 77px -279px">
				<svg id="icon_ticket_svg" style="margin-left: 6px;margin-top: 6px;"  xmlns="http://www.w3.org/2000/svg" height="44px" viewBox="0 -960 960 960" width="44px" fill="#c7c7c7"><path id="icon_ticket_path" d="m40-120 440-760 440 760H40Zm104-60h672L480-760 144-180Zm361.5-65.68q8.5-8.67 8.5-21.5 0-12.82-8.68-21.32-8.67-8.5-21.5-8.5-12.82 0-21.32 8.68-8.5 8.67-8.5 21.5 0 12.82 8.68 21.32 8.67 8.5 21.5 8.5 12.82 0 21.32-8.68ZM454-348h60v-224h-60v224Zm26-122Z"/></svg>
			</div>
			<div id="text_ticket" class="sidebar_line_item_text">TICKET<div id="contatore_ticket" class="contatore_rubrica_totale"><span id="num_ticket" class="contatore_rubrica_num">0</span></div></div>
			<div id="sidebar_ticket_sel" class="sidebar_sel"></div>
		</div> 

<!-- ===== HTML PAGINA TICKET (main071.php righe 1349-1530) ===== -->
	<!--
//			  _____ ___ ____ _  _______ _____ 
//			 |_   _|_ _/ ___| |/ / ____|_   _|
//			   | |  | | |   | ' /|  _|   | |  
//			   | |  | | |___| . \| |___  | |  
//			   |_| |___\____|_|\_\_____| |_| 
//	
-->			<div id="procione"></div>
	<div id="top_menu_ticket">
	<!--<div id="icon_arrow_day_left" onclick="scroll_days_left()"><svg viewBox="0 0 100 100" width="50" height="50"><path fill="rgb(251,255,31)" d="M90,35 L50,35 L50,15 L5,50 L50,85 L50,65 L90,65 Z"/></svg></div>
	<div id="icon_arrow_day_right" onclick="scroll_days_right()"><svg viewBox="0 0 100 100" width="50" height="50"><path fill="rgb(251,255,31)" d="M10,35 L50,35 L50,15 L95,50 L50,85 L50,65 L10,65 Z"/></svg></div>
	</div>-->
	<div id="container_ticket" class="ombra_elementi">
	<div id="lista_ticket">
	
	<div id="modal_dropdown_ticket_new_base"  class=""></div>
			<div id="modal_dropdown_ticket_new" class="all_blur"></div>
			<div id="chat_list">
            <div id="container_chat" class="chat_container">
			<div id="btn_archive_ticket" class="btn_archive" onclick="archive_tickets()">f
			<div id="title_archive_container">ARCHIVIA</div>
			<div id="icon_archive"><svg id="archive_storage" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 90 120" width="90" height="120" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="10" width="24" height="104" rx="3"/><rect x="10" y="16" width="16" height="20" rx="2"/><line x1="8" y1="50" x2="28" y2="50"/><line x1="8" y1="70" x2="28" y2="70"/><circle cx="18" cy="96" r="5"/><rect x="33" y="10" width="24" height="104" rx="3"/><rect x="37" y="16" width="16" height="20" rx="2"/><line x1="35" y1="50" x2="55" y2="50"/><line x1="35" y1="70" x2="55" y2="70"/><circle cx="45" cy="96" r="5"/><rect x="60" y="10" width="24" height="104" rx="3"/><rect x="64" y="16" width="16" height="20" rx="2"/><line x1="62" y1="50" x2="82" y2="50"/><line x1="62" y1="70" x2="82" y2="70"/><circle cx="72" cy="96" r="5"/></svg></div></div>
			<div id="chat_answers_scroll"></div>
			<div id="btn_answer_chat" onclick="add_answer()">RISPONDI</div>
			<div id="btn_send_message" onclick="send_answer()">
			<div id="freccia_send_message"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="30" height="30" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><g class="freccia_send_scorri"><path d="M-6 8 L1 15 L-6 22"/><path d="M4 8 L11 15 L4 22"/><path d="M14 8 L21 15 L14 22"/><path d="M24 8 L31 15 L24 22"/></g></svg></div>
			INVIO</div>
			<div id="btn_cancel_line_answer" onclick="cancel_answer()"></div>
			</div> 
			</div>

		    </div>
		    <div id="close_open_ticket" onClick="close_ticket()" ><svg id="close_ticket_new" xmlns="http://www.w3.org/2000/svg" height="57px" viewBox="0 -960 960 960" width="57px" fill="#fff"><path d="m249-207-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"/></svg>
		    </div>
			<div id="container_riga_ticket_new">
            <div id="selector_gravity">
			<div id="ticket_alarm" onclick="select_gravity(this.id)"><svg filter="url(#ombra-esterna)" id="icon_fire_svg" xml:space="preserve" width="51px" height="51px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"
			viewBox="0 0 4.06 5.97" fill="#C7C7C7"><path id="icon_fire_svg_path" d="M1.33 0c0.01,0.04 0.03,0.06 0.04,0.09 0.28,0.5 0.38,1.11 0.25,1.67 -0.08,0.34 -0.17,0.49 -0.29,0.79 -0.08,0.19 -0.22,0.44 -0.32,0.64 -0.01,0.02 -0.03,0.07 -0.05,0.08 -0.01,-0.04 -0.01,-0.15 -0.01,-0.2 -0.04,-0.28 -0.09,-0.57 -0.25,-0.81 -0.04,-0.06 -0.15,-0.22 -0.19,-0.23 0,0.04 0.01,0.12 0.01,0.17 0,0.04 0,0.12 0,0.16 -0.03,0.28 -0.14,0.56 -0.24,0.81 -0.06,0.17 -0.13,0.35 -0.18,0.52 -0.06,0.19 -0.1,0.38 -0.1,0.6 0,0.23 0.03,0.41 0.1,0.6 0.06,0.16 0.16,0.33 0.25,0.45 0.11,0.14 0.21,0.24 0.34,0.35 0.12,0.09 0.19,0.14 0.31,0.22 0.04,0.02 0.07,0.04 0.11,0.06 -0.01,-0.02 -0.02,-0.03 -0.04,-0.05l-0.11 -0.13c-0.14,-0.19 -0.25,-0.49 -0.25,-0.74 0,-0.29 0.04,-0.45 0.15,-0.68 0.03,-0.07 0.16,-0.28 0.19,-0.29 0.02,0.16 -0.01,0.25 0.04,0.4 0.09,0.3 0.38,0.33 0.47,0.08 0.1,-0.24 -0.03,-0.6 0.26,-1.07 0.05,-0.08 0.12,-0.19 0.18,-0.25 0.04,-0.04 0.07,-0.07 0.11,-0.11 0.02,-0.02 0.1,-0.1 0.12,-0.1 0.01,0.12 -0.08,0.28 0,0.77 0.04,0.27 0.32,1.03 0.69,0.93 0.19,-0.06 0.25,-0.33 0.25,-0.57 0.02,0 0.02,0.02 0.03,0.04l0.07 0.16c0.2,0.5 0.17,1.09 -0.18,1.51 -0.02,0.03 -0.06,0.06 -0.06,0.08 0.1,-0.04 0.29,-0.18 0.38,-0.26 0.11,-0.1 0.2,-0.19 0.3,-0.32 0.18,-0.25 0.32,-0.56 0.34,-0.94 0.04,-0.51 -0.1,-1.12 -0.35,-1.55 -0.03,-0.05 -0.22,-0.34 -0.28,-0.36 0.02,0.11 0.05,0.17 0.07,0.37 0.01,0.14 0.01,0.28 -0.03,0.4 -0.1,0.33 -0.38,0.35 -0.49,0.18 -0.11,-0.17 0,-0.52 0.03,-0.76 0.06,-0.53 -0.04,-0.98 -0.31,-1.42 -0.13,-0.21 -0.23,-0.33 -0.39,-0.5 -0.07,-0.08 -0.15,-0.15 -0.22,-0.22 -0.02,-0.02 -0.03,-0.03 -0.06,-0.05 -0.09,-0.09 -0.33,-0.27 -0.43,-0.34 -0.05,-0.04 -0.22,-0.17 -0.26,-0.18z"/></svg></div>	
			<div id="alarm_gravity" class="title_gravity">EMERGENZA</div>
			<div id="ticket_info" onclick="select_gravity(this.id)">
			<svg id='' xml:space='preserve' width='51px' height='51px' version='1.1' style='shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd' viewBox='0 0 3.09 6.65' fill='#C7C7C7'><path id='icon_fire_svg_path' d='M0.96 2.73c0.11,0.23 -0.1,0.66 -0.19,0.9 -0.11,0.3 -0.19,0.55 -0.29,0.85 -0.15,0.43 -0.49,1.42 -0.25,1.84 0.32,0.55 1.14,0.32 1.64,0 0.13,-0.09 1.28,-0.98 1.09,-1.2 -0.19,-0.24 -0.57,0.38 -0.83,0.49 -0.47,0.2 -0.1,-0.78 -0.05,-0.93 0.11,-0.35 0.22,-0.71 0.33,-1.07 0.11,-0.35 0.29,-0.8 0.11,-1.17 -0.14,-0.31 -0.5,-0.47 -0.95,-0.45 -0.74,0.04 -1.82,0.9 -1.52,1.13 0.25,0.19 0.43,-0.51 0.91,-0.39z'/><path d='M2.03 0.02c-1.14,0.28 -0.79,1.95 0.37,1.72 0.42,-0.08 0.79,-0.5 0.67,-1.05 -0.09,-0.41 -0.52,-0.79 -1.04,-0.67z'/></svg>	
			</div>
			<div id="info_gravity" class="title_gravity">NOTA</div>
			<div id="ticket_disaster" onclick="select_gravity(this.id)">
			<svg id='icon_fire_svg' xml:space='preserve' width='51px' height='51px' version='1.1' style='shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd' viewBox='0 0 12.09 11.24' fill='#C7C7C7'><path id='icon_fire_svg_path' d='M5.89 0.95c0.76,-0.15 1.01,0.64 1.3,1.13 0.37,0.65 3.85,6.9 3.92,7.1 0.12,0.37 -0.05,0.72 -0.23,0.89 -0.27,0.25 -0.57,0.23 -1.02,0.23l-6.09 0c-0.5,0 -2.03,0.08 -2.37,-0.1 -0.23,-0.12 -0.47,-0.39 -0.46,-0.77 0.01,-0.29 0.24,-0.63 0.36,-0.85 0.29,-0.52 0.58,-1.05 0.87,-1.56 1.03,-1.82 2.03,-3.72 3.06,-5.51 0.16,-0.29 0.29,-0.48 0.66,-0.56zm6.18 8.76c0.13,-0.83 -0.44,-1.53 -0.75,-2.12 -0.33,-0.63 -0.7,-1.25 -1.04,-1.87 -0.35,-0.64 -0.69,-1.25 -1.05,-1.88 -0.35,-0.62 -0.67,-1.24 -1.03,-1.85 -0.16,-0.27 -0.64,-1.22 -0.8,-1.39 -0.42,-0.43 -0.95,-0.67 -1.61,-0.58 -0.22,0.03 -0.37,0.08 -0.55,0.17 -0.09,0.04 -0.15,0.08 -0.24,0.14 -0.11,0.08 -0.08,0.06 -0.18,0.16 -0.09,0.1 -0.1,0.08 -0.18,0.19 -0.32,0.46 -1.64,2.93 -1.96,3.48 -0.34,0.61 -0.69,1.24 -1.04,1.87 -0.33,0.63 -0.71,1.25 -1.04,1.88 -0.35,0.68 -0.84,1.23 -0.46,2.2 0.3,0.78 0.98,1.12 1.78,1.12 1.94,0 3.89,0 5.83,0 0.5,0 2.56,0.04 2.9,-0.03 0.73,-0.15 1.3,-0.72 1.42,-1.49z'/> <path class='fil0' d='M5.85 2.67c-1,0.23 -0.66,1.39 -0.56,2.4 0.05,0.5 0.08,0.98 0.13,1.48 0.05,0.49 0.25,0.93 0.83,0.77 0.44,-0.13 0.43,-0.65 0.47,-1.15 0.05,-0.49 0.09,-1 0.13,-1.48 0.04,-0.42 0.15,-1.08 0.03,-1.47 -0.13,-0.43 -0.5,-0.68 -1.03,-0.55z'/> <path class='fil0' d='M5.9 7.97c-1.19,0.23 -0.83,1.96 0.32,1.74 0.42,-0.07 0.79,-0.49 0.7,-1.02 -0.07,-0.43 -0.5,-0.82 -1.02,-0.72z'/></svg>
			</div>
			<div id="disaster_gravity" class="title_gravity">PROBLEMA</div>
			<div id="ticket_emergency" onclick="select_gravity(this.id)">
			<svg class="icon_gravity_svg" width="51px" height="51px" viewBox="0 0 24 24" fill="#C7C7C7"><path d='M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z'/></svg>
			</div>
			<div id="emergency_gravity" class="title_gravity">AZIONE IMMEDIATA</div>
			</div>
			<div id="riga_ticket_new" class="riga_ticket ombra_elementi_ticket">
			<div id="riga_ticket_date_new" class="cont_data_ticket"><div class="cont_data_day"></div><div class="cont_data_month"></div><div class="cont_data_year"></div><div class="cont_data_diff"></div></div>
			<div id="riga_nome_new" class="riga_ticket_nome" contenteditable="false" data-placeholder="INSERISCI TITOLO"  oninput="formatta_maiuscolo(this)"></div>
			<div id="ticket_warning_new" class="cont_warning_ticket cont_warning_ticket_info" contenteditable="false" onclick="open_selector_gravity(event)">GRAVITA
			<div id="icon_select_gravity" class="placeholder_gravity"></div>	
			</div>
			<div id="riga_infobar_new" class="riga_ticket_infobar" onclick="open_list_recipients(event, this)">
			<div id="recipients_list"></div>
			<div id="recipients_placeholder_new">SELEZIONA DESTINATARI TICKET</div>
			<div id="recipients_list_dropdown">
			<div class="recipients" onclick="seleziona_destinatario_chat(event,'ANDREA')">ANDREA</div>
			<div class="recipients" onclick="seleziona_destinatario_chat(event,'ANTONIO')">ANTONIO</div>
            <div class="recipients" onclick="seleziona_destinatario_chat(event,'AURORA')">AURORA</div>
			<div class="recipients" onclick="seleziona_destinatario_chat(event,'GIANLUCA')">GIANLUCA</div>
			<div class="recipients" onclick="seleziona_destinatario_chat(event,'GIORGIO')">GIORGIO</div>
			<div class="recipients" onclick="seleziona_destinatario_chat(event,'LARA')">LARA</div>
            <div class="recipients" onclick="seleziona_destinatario_chat(event,'MICHELE')">MICHELE</div>
            <div class="recipients" onclick="seleziona_destinatario_chat(event,'NICOLA')">NICOLA</div>
            <div class="recipients" onclick="seleziona_destinatario_chat(event,'PIETRO')">PIETRO</div>
			</div>
			</div>
			<div id="riga_tipo_argomento_new" class="riga_tipo_argomento" contenteditable="false" onclick="apri_field_dropdown(event)">SETTORE
			  <div id="field_dropdown" class="field_dropdown">
						<div class="field_tipo" onclick="seleziona_field(event,'ELETTRICO')">ELETTRICO</div>
						<div class="field_tipo" onclick="seleziona_field(event,'TERMOIDRAULICO')">TERMOIDRAULICO</div>
						<div class="field_tipo" onclick="seleziona_field(event,'FOTOVOLTAICO')">FOTOVOLTAICO</div>
						<div class="field_tipo" onclick="seleziona_field(event,'SPECIALE')">SPECIALE</div>
			  </div>
			</div>
			<div id="riga_ticket_reply_new" class="cont_reply_ticket"><div class="cont_numero_reply">0</div><div class="cont_label_RISPOSTE_ticket">RISPOSTE</div></div>
			<div id="ticket_messaggio_new" class="riga_ticket_messaggio" contenteditable="true" data-placeholder="INSERISCI DESCRIZIONE" ></div>
			<div id="riga_ticket_over_new"></div>
			<div id="chiudi_new_ticket" onClick="chiudi_ticket_new()" ><svg id="close_ticket_new" xmlns="http://www.w3.org/2000/svg" height="57px" viewBox="0 -960 960 960" width="57px" fill="#fff"><path d="m249-207-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"/></svg></div>
			</div>

			</div>

			<div id="pulsante_salva_ticket" onclick="save_new_ticket()">CREA TICKET</div>
		    <div id="filter_tickets">
	       
			<div id="filter_recipient">FILTRA PER DESTINATARIO	
			</div>
			<div id="select_recipient" onClick="apri_lista_destinatari()">SELEZIONA
			<div id="dropdown_recipients">
			<div class="recipients_ticket" onclick="filtra_destinatario(event,'AURORA')">AURORA</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'MICHELE')">MICHELE</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'NICOLA')">NICOLA</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'ANTONIO')">ANTONIO</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'GIANLUCA')">GIANLUCA</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'GIORGIO')">GIORGIO</div>
            <div class="recipients_ticket" onclick="filtra_destinatario(event,'PIETRO')">PIETRO</div>
			</div>
			</div>
			<div id="select_gravity">
			<div id="filter_gravity">FILTRA PER GRAVITA</div>
			<div id="gravity_classes_selection">
			<div id="info_icon" class="gravity_square" onClick="filter_gravity(this.id)"><svg class="icon_gravity_svg" width="33" height="33" viewBox="0 0 3.09 6.65" fill="#ffd400"><path d='M0.96 2.73c0.11,0.23 -0.1,0.66 -0.19,0.9 -0.11,0.3 -0.19,0.55 -0.29,0.85 -0.15,0.43 -0.49,1.42 -0.25,1.84 0.32,0.55 1.14,0.32 1.64,0 0.13,-0.09 1.28,-0.98 1.09,-1.2 -0.19,-0.24 -0.57,0.38 -0.83,0.49 -0.47,0.2 -0.1,-0.78 -0.05,-0.93 0.11,-0.35 0.22,-0.71 0.33,-1.07 0.11,-0.35 0.29,-0.8 0.11,-1.17 -0.14,-0.31 -0.5,-0.47 -0.95,-0.45 -0.74,0.04 -1.82,0.9 -1.52,1.13 0.25,0.19 0.43,-0.51 0.91,-0.39z'/><path d='M2.03 0.02c-1.14,0.28 -0.79,1.95 0.37,1.72 0.42,-0.08 0.79,-0.5 0.67,-1.05 -0.09,-0.41 -0.52,-0.79 -1.04,-0.67z'/></svg></div>
			<div id="alert_icon" class="gravity_square" onClick="filter_gravity(this.id)"><svg class="icon_gravity_svg" width="33" height="33" viewBox="0 0 12.09 11.24" fill="#ff8c00"><path d='M5.89 0.95c0.76,-0.15 1.01,0.64 1.3,1.13 0.37,0.65 3.85,6.9 3.92,7.1 0.12,0.37 -0.05,0.72 -0.23,0.89 -0.27,0.25 -0.57,0.23 -1.02,0.23l-6.09 0c-0.5,0 -2.03,0.08 -2.37,-0.1 -0.23,-0.12 -0.47,-0.39 -0.46,-0.77 0.01,-0.29 0.24,-0.63 0.36,-0.85 0.29,-0.52 0.58,-1.05 0.87,-1.56 1.03,-1.82 2.03,-3.72 3.06,-5.51 0.16,-0.29 0.29,-0.48 0.66,-0.56zm6.18 8.76c0.13,-0.83 -0.44,-1.53 -0.75,-2.12 -0.33,-0.63 -0.7,-1.25 -1.04,-1.87 -0.35,-0.64 -0.69,-1.25 -1.05,-1.88 -0.35,-0.62 -0.67,-1.24 -1.03,-1.85 -0.16,-0.27 -0.64,-1.22 -0.8,-1.39 -0.42,-0.43 -0.95,-0.67 -1.61,-0.58 -0.22,0.03 -0.37,0.08 -0.55,0.17 -0.09,0.04 -0.15,0.08 -0.24,0.14 -0.11,0.08 -0.08,0.06 -0.18,0.16 -0.09,0.1 -0.1,0.08 -0.18,0.19 -0.32,0.46 -1.64,2.93 -1.96,3.48 -0.34,0.61 -0.69,1.24 -1.04,1.87 -0.33,0.63 -0.71,1.25 -1.04,1.88 -0.35,0.68 -0.84,1.23 -0.46,2.2 0.3,0.78 0.98,1.12 1.78,1.12 1.94,0 3.89,0 5.83,0 0.5,0 2.56,0.04 2.9,-0.03 0.73,-0.15 1.3,-0.72 1.42,-1.49z'/><path d='M5.85 2.67c-1,0.23 -0.66,1.39 -0.56,2.4 0.05,0.5 0.08,0.98 0.13,1.48 0.05,0.49 0.25,0.93 0.83,0.77 0.44,-0.13 0.43,-0.65 0.47,-1.15 0.05,-0.49 0.09,-1 0.13,-1.48 0.04,-0.42 0.15,-1.08 0.03,-1.47 -0.13,-0.43 -0.5,-0.68 -1.03,-0.55z'/><path d='M5.9 7.97c-1.19,0.23 -0.83,1.96 0.32,1.74 0.42,-0.07 0.79,-0.49 0.7,-1.02 -0.07,-0.43 -0.5,-0.82 -1.02,-0.72z'/></svg></div>
			<div id="fire_icon" class="gravity_square" onClick="filter_gravity(this.id)"><svg class="icon_gravity_svg" width="33" height="33" viewBox="0 0 4.06 5.97" fill="#e60000" ><path d='M1.33 0c0.01,0.04 0.03,0.06 0.04,0.09 0.28,0.5 0.38,1.11 0.25,1.67 -0.08,0.34 -0.17,0.49 -0.29,0.79 -0.08,0.19 -0.22,0.44 -0.32,0.64 -0.01,0.02 -0.03,0.07 -0.05,0.08 -0.01,-0.04 -0.01,-0.15 -0.01,-0.2 -0.04,-0.28 -0.09,-0.57 -0.25,-0.81 -0.04,-0.06 -0.15,-0.22 -0.19,-0.23 0,0.04 0.01,0.12 0.01,0.17 0,0.04 0,0.12 0,0.16 -0.03,0.28 -0.14,0.56 -0.24,0.81 -0.06,0.17 -0.13,0.35 -0.18,0.52 -0.06,0.19 -0.1,0.38 -0.1,0.6 0,0.23 0.03,0.41 0.1,0.6 0.06,0.16 0.16,0.33 0.25,0.45 0.11,0.14 0.21,0.24 0.34,0.35 0.12,0.09 0.19,0.14 0.31,0.22 0.04,0.02 0.07,0.04 0.11,0.06 -0.01,-0.02 -0.02,-0.03 -0.04,-0.05l-0.11 -0.13c-0.14,-0.19 -0.25,-0.49 -0.25,-0.74 0,-0.29 0.04,-0.45 0.15,-0.68 0.03,-0.07 0.16,-0.28 0.19,-0.29 0.02,0.16 -0.01,0.25 0.04,0.4 0.09,0.3 0.38,0.33 0.47,0.08 0.1,-0.24 -0.03,-0.6 0.26,-1.07 0.05,-0.08 0.12,-0.19 0.18,-0.25 0.04,-0.04 0.07,-0.07 0.11,-0.11 0.02,-0.02 0.1,-0.1 0.12,-0.1 0.01,0.12 -0.08,0.28 0,0.77 0.04,0.27 0.32,1.03 0.69,0.93 0.19,-0.06 0.25,-0.33 0.25,-0.57 0.02,0 0.02,0.02 0.03,0.04l0.07 0.16c0.2,0.5 0.17,1.09 -0.18,1.51 -0.02,0.03 -0.06,0.06 -0.06,0.08 0.1,-0.04 0.29,-0.18 0.38,-0.26 0.11,-0.1 0.2,-0.19 0.3,-0.32 0.18,-0.25 0.32,-0.56 0.34,-0.94 0.04,-0.51 -0.1,-1.12 -0.35,-1.55 -0.03,-0.05 -0.22,-0.34 -0.28,-0.36 0.02,0.11 0.05,0.17 0.07,0.37 0.01,0.14 0.01,0.28 -0.03,0.4 -0.1,0.33 -0.38,0.35 -0.49,0.18 -0.11,-0.17 0,-0.52 0.03,-0.76 0.06,-0.53 -0.04,-0.98 -0.31,-1.42 -0.13,-0.21 -0.23,-0.33 -0.39,-0.5 -0.07,-0.08 -0.15,-0.15 -0.22,-0.22 -0.02,-0.02 -0.03,-0.03 -0.06,-0.05 -0.09,-0.09 -0.33,-0.27 -0.43,-0.34 -0.05,-0.04 -0.22,-0.17 -0.26,-0.18z'/></svg></div>
			<div id="special_spanner_icon" class="gravity_square" onClick="filter_gravity(this.id)"><svg class="icon_gravity_svg" width="33" height="33" viewBox="0 0 24 24" fill="#00b4d8"><path d='M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z'/></svg></div>
			</div>
			</div>
			</div>
		<div id="btn_archive_tickets" class="ticket_archived" onClick="mostra_ticket_archived()">ARCHIVIATI<div id="contatore_ticket_archiviati" class="contatore_rubrica_archiviati"><span id="num_ticket_archiviati" class="contatore_rubrica_num">0</span></div></div>
		<div id="title_archived">TICKET ARCHIVIATI</div>
		<div id="archived_ticket_list" class="list_archivied">
		<div id="lista_ticket_archiviati" class="lista_ticket_archiviati"></div>
		<div id="delete_archived_ticket" class="delete_ticket_archived" onclick="delete_archived_ticket()">
		<svg id="delete_consumer_svg" filter="url(#ombra-esterna)" xmlns="http://www.w3.org/2000/svg" height="57px" viewBox="0 -960 960 960" width="57px" fill="#E7E7E7"><path id="delete_consumer_svg_path" d="M261-120q-24.75 0-42.37-17.63Q201-155.25 201-180v-570h-41v-60h188v-30h264v30h188v60h-41v570q0 24-18 42t-42 18H261Zm438-630H261v570h438v-570ZM367-266h60v-399h-60v399Zm166 0h60v-399h-60v399ZM261-750v570-570Z"/></svg>	
		</div>
	    <div id="restore_ticket_archived" onclick="restore_ticket()">
		<svg id="icon_restore_archived" xmlns="http://www.w3.org/2000/svg" width="90px" height="90px" viewBox="0 0 50 50" fill="none" stroke="#eee" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 29a14 14 0 1 0 4-13"/><path d="M11 8v9h9"/><path d="M27 21v6l5 3"/><path d="M30 38h10M30 43h10" stroke-width="2.5"/></svg>
		<div id="title_restore_archived" class="title_restored">RIPRISTINA TICKET</div>
		</div>
		</div>
		<div id="close_tickets_archived" onClick="close_ticket_archived()" onmouseover="sopra_chiudi_lista_archiviati()" onmouseout="fuori_chiudi_lista_archiviati()" onmouseout="this.style.backgroundColor='#1e1a1a'"><svg id="close_rub" xmlns="http://www.w3.org/2000/svg" height="57px" viewBox="0 -960 960 960" width="57px" fill="#fff"><path d="m249-207-42-42 231-231-231-231 42-42 231 231 231-231 42 42-231 231 231 231-42 42-231-231-231 231Z"/></svg></div>
		<div id="add_ticket" class="add_ticket _non_selezionabile" onclick="aggiungi_ticket()" onMouseOver="sopra_pul_nuovo_ticket()" onMouseOut="fuori_pul_nuovo_ticket()"></div>
	
<!--
//			  _____ ___ ____ _  _______ _____ 
//			 |_   _|_ _/ ___| |/ / ____|_   _|
//			   | |  | | |   | ' /|  _|   | |  
//			   | |  | | |___| . \| |___  | |  
//			   |_| |___\____|_|\_\_____| |_| 
//	

-->    
		
	
		
		
		<div id="savestate_ticket"><div id="savestate_ticket_title">PROMEMORIA INVIATO VIA MAIL!</div></div>

<script>

/* ===== Sidebar TICKET: hover (mouseover/mouseleave) (main071.php righe 2453-2471) ===== */
		$("#sidebar_ticket").mouseover(function(){
			if (sidebar_large&&sidebar_button_attivo!="ticket"){
			$(this).css({
					  "background": "#4A3D00",
					  "color": "",
					});
				//$("#text_contact").css("color","#ff0").css("font-weight","600");
				}
			});

		$("#sidebar_ticket").mouseleave(function(){ 
			if (sidebar_large&&sidebar_button_attivo!="ticket"){
			$(this).css({
					"background": "",
					  "color": "",
					});
			$("#text_ticket").css("color","").css("font-weight","");;
			}
			});

/* ===== Sidebar TICKET: click (main071.php righe 3682-3698) ===== */
		// Gestione click sulla voce ticket
$("#sidebar_ticket").click(function() {
	$("#container_centrale").css("background-position","-2700px center")
	resetta_pulsanti_sidebar();
	if (sidebar_button_attivo!="ticket"){
		resetta_sidebar();

		jQuery("#sidebar_ticket_sel").animate({ width: 13 }, velocit_anim_sidebar/3);
		}
	sidebar_button_attivo="ticket";
	$("#text_ticket").css("color","#ff0").css("font-weight","970");
	$("#icon_ticket_svg").attr("fill","#ff0").css("background-color", "#414141");
	jQuery("#sidebar_ticket").css("background-color","#1e1a1a");
    $("#container_ticket").css("background-color","#7f684e");
   // $("#container_ticket").css("background-color","#927555");
    caricaTicket();
});

/* ===== mostra_barra_ticket (main071.php righe 6808-6815) ===== */
function mostra_barra_ticket(){
	$("#top_bar_menu").fadeOut(tempo_transizioni);
	$("#top_menu_magazzino").fadeOut(tempo_transizioni);
	$("#top_menu_ticket").fadeIn(tempo_transizioni);
	$("#procione").fadeIn(tempo_transizioni);
	orders_ticket();
	// $("#filtri_magazzino").delay(tempo_transizioni).fadeIn(tempo_transizioni);
}

/* ===== hover pulsante nuovo ticket (main071.php righe 9519-9525) ===== */
		function sopra_pul_nuovo_ticket(){
			jQuery("#add_ticket").removeClass("anim_add_ticket_back").addClass("anim_add_ticket");
		}
////////////////////////////////////////////////////////////////////////////////////////////////////
		function fuori_pul_nuovo_ticket(){
			jQuery("#add_ticket").removeClass("anim_add_ticket").addClass("anim_add_ticket_back");
		}

/* ===== delta_ora_ticket (main071.php righe 10011-10021) ===== */
	  function delta_ora_ticket(giorno,mese,anno) {
		  
		  var dates = mese+"/"+giorno+"/"+anno;
		  //console.log(orarioserver)
		  //new Date(dates)
//				console.log(oraserver);
//				console.log(new Date(dates).getTime()/1000);
//				console.log(Math.floor((oraserver-new Date(dates).getTime()/1000)/86400));
		  return Math.floor((orarioserver-new Date(dates).getTime()/1000)/86400);
		  
	}

/* ===== BLOCCO TICKET PRINCIPALE: righe, caricamento, nicescroll, filtri, chat/risposte, archiviazione, salvataggio, remind, notifiche (main071.php righe 10834-14028) ===== */
//			  _____ ___ ____ _  _______ _____ 
//			 |_   _|_ _/ ___| |/ / ____|_   _|
//			   | |  | | |   | ' /|  _|   | |  
//			   | |  | | |___| . \| |___  | |  
//			   |_| |___\____|_|\_\_____| |_| 
//	
//////////////////////////////////////////////////////////////////////////////
	function sopra_riga_ticket(riga){
		//$("#riga_nome"+riga).css("background-color","#fff")
//		$("#riga_ticket_"+riga).css("opacity","0.77")
		$("#riga_nome_"+riga).css("background-color","#272727")
		$("#riga_nome_"+riga).css("color","#FFE100")
		$("#riga_ticket_"+riga).css("background-color","#3f3f3f")
		$("#riga_ticket_date_"+riga).css("background-color","#570000")
		$("#riga_ticket_reply_"+riga).css("background-color","#570000")
		$("#riga_infobar_"+riga).css("background-color","#232323")
	}
//////////////////////////////////////////////////////////////////////////////
	function fuori_riga_ticket(riga){
		//$("#riga_nome"+riga).css("background-color","#676767")
//		$("#riga_ticket_"+riga).css("opacity","1")
		$("#riga_nome_"+riga).css("background-color","#414141")
		$("#riga_nome_"+riga).css("color","#00eeff")
		$("#riga_ticket_"+riga).css("background-color","#4e4e4e")
		$("#riga_ticket_date_"+riga).css("background-color","#252525")
		$("#riga_ticket_reply_"+riga).css("background-color","#373737")
		$("#riga_infobar_"+riga).css("background-color","#373737")
	}
//////////////////////////////////////////////////////////////////////////////
	function popola_lista_ticket(){
		var colore_info="#0057bc";
		var color_alert="#6f4e00";
		var fire="<svg id='' style='margin-top: 9px;' xml:space='preserve' width='47px'  version='1.1' style='shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd' viewBox='0 0 4.06 5.97' fill='#C7C7C7'><path id='icon_fire_svg_path' d='M1.33 0c0.01,0.04 0.03,0.06 0.04,0.09 0.28,0.5 0.38,1.11 0.25,1.67 -0.08,0.34 -0.17,0.49 -0.29,0.79 -0.08,0.19 -0.22,0.44 -0.32,0.64 -0.01,0.02 -0.03,0.07 -0.05,0.08 -0.01,-0.04 -0.01,-0.15 -0.01,-0.2 -0.04,-0.28 -0.09,-0.57 -0.25,-0.81 -0.04,-0.06 -0.15,-0.22 -0.19,-0.23 0,0.04 0.01,0.12 0.01,0.17 0,0.04 0,0.12 0,0.16 -0.03,0.28 -0.14,0.56 -0.24,0.81 -0.06,0.17 -0.13,0.35 -0.18,0.52 -0.06,0.19 -0.1,0.38 -0.1,0.6 0,0.23 0.03,0.41 0.1,0.6 0.06,0.16 0.16,0.33 0.25,0.45 0.11,0.14 0.21,0.24 0.34,0.35 0.12,0.09 0.19,0.14 0.31,0.22 0.04,0.02 0.07,0.04 0.11,0.06 -0.01,-0.02 -0.02,-0.03 -0.04,-0.05l-0.11 -0.13c-0.14,-0.19 -0.25,-0.49 -0.25,-0.74 0,-0.29 0.04,-0.45 0.15,-0.68 0.03,-0.07 0.16,-0.28 0.19,-0.29 0.02,0.16 -0.01,0.25 0.04,0.4 0.09,0.3 0.38,0.33 0.47,0.08 0.1,-0.24 -0.03,-0.6 0.26,-1.07 0.05,-0.08 0.12,-0.19 0.18,-0.25 0.04,-0.04 0.07,-0.07 0.11,-0.11 0.02,-0.02 0.1,-0.1 0.12,-0.1 0.01,0.12 -0.08,0.28 0,0.77 0.04,0.27 0.32,1.03 0.69,0.93 0.19,-0.06 0.25,-0.33 0.25,-0.57 0.02,0 0.02,0.02 0.03,0.04l0.07 0.16c0.2,0.5 0.17,1.09 -0.18,1.51 -0.02,0.03 -0.06,0.06 -0.06,0.08 0.1,-0.04 0.29,-0.18 0.38,-0.26 0.11,-0.1 0.2,-0.19 0.3,-0.32 0.18,-0.25 0.32,-0.56 0.34,-0.94 0.04,-0.51 -0.1,-1.12 -0.35,-1.55 -0.03,-0.05 -0.22,-0.34 -0.28,-0.36 0.02,0.11 0.05,0.17 0.07,0.37 0.01,0.14 0.01,0.28 -0.03,0.4 -0.1,0.33 -0.38,0.35 -0.49,0.18 -0.11,-0.17 0,-0.52 0.03,-0.76 0.06,-0.53 -0.04,-0.98 -0.31,-1.42 -0.13,-0.21 -0.23,-0.33 -0.39,-0.5 -0.07,-0.08 -0.15,-0.15 -0.22,-0.22 -0.02,-0.02 -0.03,-0.03 -0.06,-0.05 -0.09,-0.09 -0.33,-0.27 -0.43,-0.34 -0.05,-0.04 -0.22,-0.17 -0.26,-0.18z'/></svg>"
		
		var info="<svg id='' style='margin-top: 18px;' xml:space='preserve' height='51px'  version='1.1' style='shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd' viewBox='0 0 3.09 6.65' fill='#C7C7C7'><path id='icon_fire_svg_path' d='M0.96 2.73c0.11,0.23 -0.1,0.66 -0.19,0.9 -0.11,0.3 -0.19,0.55 -0.29,0.85 -0.15,0.43 -0.49,1.42 -0.25,1.84 0.32,0.55 1.14,0.32 1.64,0 0.13,-0.09 1.28,-0.98 1.09,-1.2 -0.19,-0.24 -0.57,0.38 -0.83,0.49 -0.47,0.2 -0.1,-0.78 -0.05,-0.93 0.11,-0.35 0.22,-0.71 0.33,-1.07 0.11,-0.35 0.29,-0.8 0.11,-1.17 -0.14,-0.31 -0.5,-0.47 -0.95,-0.45 -0.74,0.04 -1.82,0.9 -1.52,1.13 0.25,0.19 0.43,-0.51 0.91,-0.39z'/><path d='M2.03 0.02c-1.14,0.28 -0.79,1.95 0.37,1.72 0.42,-0.08 0.79,-0.5 0.67,-1.05 -0.09,-0.41 -0.52,-0.79 -1.04,-0.67z'/></svg>"
		
		var warning="<svg id='icon_fire_svg' style='margin-top: 17px;' xml:space='preserve' width='57px'  version='1.1' style='shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd' viewBox='0 0 12.09 11.24' fill='#C7C7C7'><path id='icon_fire_svg_path' d='M5.89 0.95c0.76,-0.15 1.01,0.64 1.3,1.13 0.37,0.65 3.85,6.9 3.92,7.1 0.12,0.37 -0.05,0.72 -0.23,0.89 -0.27,0.25 -0.57,0.23 -1.02,0.23l-6.09 0c-0.5,0 -2.03,0.08 -2.37,-0.1 -0.23,-0.12 -0.47,-0.39 -0.46,-0.77 0.01,-0.29 0.24,-0.63 0.36,-0.85 0.29,-0.52 0.58,-1.05 0.87,-1.56 1.03,-1.82 2.03,-3.72 3.06,-5.51 0.16,-0.29 0.29,-0.48 0.66,-0.56zm6.18 8.76c0.13,-0.83 -0.44,-1.53 -0.75,-2.12 -0.33,-0.63 -0.7,-1.25 -1.04,-1.87 -0.35,-0.64 -0.69,-1.25 -1.05,-1.88 -0.35,-0.62 -0.67,-1.24 -1.03,-1.85 -0.16,-0.27 -0.64,-1.22 -0.8,-1.39 -0.42,-0.43 -0.95,-0.67 -1.61,-0.58 -0.22,0.03 -0.37,0.08 -0.55,0.17 -0.09,0.04 -0.15,0.08 -0.24,0.14 -0.11,0.08 -0.08,0.06 -0.18,0.16 -0.09,0.1 -0.1,0.08 -0.18,0.19 -0.32,0.46 -1.64,2.93 -1.96,3.48 -0.34,0.61 -0.69,1.24 -1.04,1.87 -0.33,0.63 -0.71,1.25 -1.04,1.88 -0.35,0.68 -0.84,1.23 -0.46,2.2 0.3,0.78 0.98,1.12 1.78,1.12 1.94,0 3.89,0 5.83,0 0.5,0 2.56,0.04 2.9,-0.03 0.73,-0.15 1.3,-0.72 1.42,-1.49z'/> <path class='fil0' d='M5.85 2.67c-1,0.23 -0.66,1.39 -0.56,2.4 0.05,0.5 0.08,0.98 0.13,1.48 0.05,0.49 0.25,0.93 0.83,0.77 0.44,-0.13 0.43,-0.65 0.47,-1.15 0.05,-0.49 0.09,-1 0.13,-1.48 0.04,-0.42 0.15,-1.08 0.03,-1.47 -0.13,-0.43 -0.5,-0.68 -1.03,-0.55z'/> <path class='fil0' d='M5.9 7.97c-1.19,0.23 -0.83,1.96 0.32,1.74 0.42,-0.07 0.79,-0.49 0.7,-1.02 -0.07,-0.43 -0.5,-0.82 -1.02,-0.72z'/></svg>"

	}

function caricaTicket(callback){
			//$("#container_warehouse").removeClass("ombra_elementi").fadeOut(tempo_transizioni);
// il cambio di sezione (nascondi gli altri container, mostra container_ticket) va fatto PRIMA di
// mostra_barra_ticket(): questa richiama orders_ticket()->crea_slider(), che tocca jquery-ui e in
// passato (vedi crea_slider) poteva lanciare un'eccezione non gestita a meta' funzione, interrompendo
// tutto cio' che veniva dopo e lasciando il container della sezione precedente ancora visibile.
// Mettendo qui il cambio di sezione, anche un eventuale errore futuro in mostra_barra_ticket() non
// puo' piu' impedire il passaggio a container_ticket.
$("#filtri_magazzino").fadeOut(tempo_transizioni);
$("#container_rubrica").stop(true, true).fadeOut(tempo_transizioni);
$("#container_orders").stop(true, true).fadeOut(tempo_transizioni);
$("#container_calendar").stop(true, true).fadeOut(tempo_transizioni);
$("#add_event").fadeOut(tempo_transizioni);
$("#filter_orders").fadeOut(tempo_transizioni);

// stop(true,true): se si arriva qui subito dopo aver aperto il magazzino, la sua fadeIn puo'
// essere ancora in coda su questo elemento e "vincere" sul fadeOut lasciandolo visibile dietro
// a container_ticket (vedi mostra_pannello_magazzino)
$("#container_warehouse").stop(true, true).fadeOut(tempo_transizioni);
$("#container_ticket").stop(true, true).fadeIn(tempo_transizioni);
mostra_barra_ticket();
$("#top_bar_menu").fadeOut(tempo_transizioni);
$("#add_consumer").fadeOut(tempo_transizioni);
$("#add_warehouse").fadeOut(tempo_transizioni);
$("#add_order").fadeOut(tempo_transizioni);
$("#add_ticket").delay(tempo_transizioni).fadeIn(tempo_transizioni);
$("#btn_archive_tickets").delay(tempo_transizioni).fadeIn(tempo_transizioni);
$("#pulsante_salva_ticket").fadeOut(tempo_transizioni);
$("#filter_tickets").delay(tempo_transizioni).fadeIn(tempo_transizioni);

			$.ajax({
				url: 'load_tickets.php',
				type: 'GET',
				dataType: 'json',
				success: function (data) {
					if (Array.isArray(data)) {
						// ATTENZIONE: l'ordine dei campi deve restare identico a quello con cui
						// il PHP in cima alla pagina valorizza Ticket (righe 176-199) e a quello
						// che populate_ticket_page() si aspetta di leggere per indice numerico.
						Ticket = data.map(function(item) {
							return [
								item.ID,                  // 0
								item.titolo_ticket,       // 1
								item.descrizione_ticket,     // 2
								item.data,          // 3
								item.remind_data,         // 4
								item.stato,           // 5
								item.destinazione,           // 6
								item.destinatari,               // 7
								item.gravita,            // 8
								item.risposte,     // 9
								item.mail_reminder,       // 10
								item.chiusura
							];
						});
					} else {
						console.error('Caricamento ticket non valido:', data);
						return;
					}
					ticket_filtrati = Ticket;
					gravita_attiva = null;
					$(".gravity_square").removeClass("gravity_square_selected");
					$("#container_ticket").css("border", "");
					populate_ticket_page();
					update_counter_tickets();
					if (typeof callback === 'function') callback();
					
				},
				error: function(err) {
					console.error('Errore caricamento tickets:', err.status, err.responseText);
				},		complete: function() {
					//aggiungi_campo_giorni_ticket();
				}

			});
		
		}
//////////////////////////////////////////////////////////////////////////////////////////////////////////
	function aggiungi_campo_giorni_ticket(){
		   var data_ticket = Ticket[x][3];
		   var day_ticket = parseInt(Ticket[x][3].split("-")[2]);
		   var month_ticket = parseInt(Ticket[x][3].split("-")[1]);
		   var year_ticket = parseInt(Ticket[x][3].split("-")[0]);
				delta_ora_ticket(day_ticket,month_ticket,year_ticket) 
	};	
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
		
	// usata da crea_slider per il range dello slider #procione: stessa logica di confronto di
	// trova_ticket_max_min (date reali dei ticket, campo [3] data_ticket_obj), invece del vecchio
	// arr[i][campo] che leggeva un indice (13) inesistente nelle righe di Ticket e dava sempre undefined.
	// ticket_min_day/ticket_max_day sono il timestamp (ms, Date.getTime()) della data piu' vecchia/piu'
	// recente: e' un dominio numerico (min <= max, richiesto da jQuery UI) da cui si puo' ricostruire la
	// data reale con new Date(valore) per mostrarla nelle etichette DA/A (vedi formatta_data_slider)
	function trova_ticket_max_min_(arr) {
			  if (!arr || arr.length === 0) return null;

			  let indiceMax = 0;
			  let indiceMin = 0;

			  for (let i = 1; i < arr.length; i++) {
				if (data_ticket_obj(arr[i]) > data_ticket_obj(arr[indiceMax])) {
				  indiceMax = i;
				}
				if (data_ticket_obj(arr[i]) < data_ticket_obj(arr[indiceMin])) {
				  indiceMin = i;
				}
			  }

			  ticket_min_day = data_ticket_obj(arr[indiceMin]).getTime();
			  ticket_max_day = data_ticket_obj(arr[indiceMax]).getTime();

			  return null;
}
	
//////////////////////////////////////////////////////////////////////////////////////////////////////////
/////funzione per attivare il nicescroll dei ticket se questi superano l'altezza della pagina
function attiva_nicescroll_ticket() {
    var $lista = $("#lista_ticket");
    $lista.getNiceScroll().remove();
    $lista.niceScroll({
        cursorcolor: "rgb(255, 0, 0)",
        cursorborder: "0px none #000",
        cursorborderradius: "0px",
        cursoropacitymax: "0.5",
	    cursorwidth: "15px",
        autohidemode: true,
        railalign: "right",
        railoffset: { top: 0, left: 22 },
        horizrailenabled: false,
        background: "rgba(255,255,255,0.11)",
        zindex: 98
    });
    attiva_nicescroll_ticket_messaggio();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
/////nicescroll della lista dei ticket archiviati
function attiva_nicescroll_archiviati() {
    var $lista = $("#lista_ticket_archiviati");
    $lista.getNiceScroll().remove();
    $lista.niceScroll({
        cursorcolor: "rgb(255, 0, 0)",
        cursorborder: "0px none #000",
        cursorborderradius: "0px",
        cursoropacitymax: "0.5",
        cursorwidth: "15px",
        autohidemode: true,
        railalign: "right",
        railoffset: { top: 0, left: 15 },
        horizrailenabled: false,
        background: "rgba(255,255,255,0.11)",
        zindex: 98
    });
    attiva_nicescroll_ticket_messaggio();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////nicescroll dei ticket_messaggio (nuovo ed esistenti): attivo solo se il testo supera l'altezza del div
function attiva_nicescroll_ticket_messaggio() {
    $(".riga_ticket_messaggio").each(function() { nicescroll_ticket_messaggio_singolo($(this)); });
    // le card possono essere ancora nascoste/in animazione (altezza 0): si riprova a fine disegno
    setTimeout(function() {
        $(".riga_ticket_messaggio").each(function() { nicescroll_ticket_messaggio_singolo($(this)); });
    }, 400);
}
function nicescroll_ticket_messaggio_singolo($msg) {
    var el = $msg[0];
    var ns = $msg.getNiceScroll();
    if (el.scrollHeight <= el.clientHeight + 1 && !ns.length) return; // niente da scrollare
    if (!ns.length) {
        $msg.niceScroll({
            cursorcolor: "rgb(255, 0, 0)",
            cursorborder: "0px none #000",
            cursorborderradius: "0px",
            cursoropacitymax: "0.5",
            cursorwidth: "10px",
            autohidemode: true,
            railalign: "right",
            horizrailenabled: false,
            background: "rgba(255,255,255,0.11)",
            zindex: 98
        });
    } else {
        ns.resize();
    }
    // segue il cursore di scrittura: porta in fondo il testo appena digitato
    var sel = window.getSelection();
    if (sel && sel.rangeCount && el.contains(sel.anchorNode)) {
        var r = sel.getRangeAt(0).cloneRange();
        r.collapse(false);
        var rc = r.getClientRects()[0], bc = el.getBoundingClientRect();
        if (rc && rc.bottom > bc.bottom) el.scrollTop += rc.bottom - bc.bottom + 4;
    }
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////nicescroll dei destinatari scelti per le risposte (select_recipient_text_<idx>, vedi seleziona_destinatario_chat):
/////attivo solo se i nomi selezionati superano in larghezza il badge (.chat_answer_recipient, width fissa), al posto
/////della scrollbar nativa di overflow-x (vedi .chat_answer_recipient_text in CSS). Stesso criterio di
/////attiva_nicescroll_ticket_messaggio ma in orizzontale
function attiva_nicescroll_destinatari_chat() {
    $(".chat_answer_recipient_text").each(function() { nicescroll_destinatari_chat_singolo($(this)); });
    // il badge puo' essere ancora nascosto/appena disegnato (larghezza 0): si riprova a fine disegno
    setTimeout(function() {
        $(".chat_answer_recipient_text").each(function() { nicescroll_destinatari_chat_singolo($(this)); });
    }, 400);
}
function nicescroll_destinatari_chat_singolo($testo) {
    var el = $testo[0];
    var ns = $testo.getNiceScroll();
    if (el.scrollWidth <= el.clientWidth + 1) {
        if (ns.length) ns.remove(); // i nomi rientrano nel badge: niente piu' da scrollare
        return;
    }
    if (!ns.length) {
        $testo.niceScroll({
            cursorcolor: "rgb(255, 0, 0)",
            cursorborder: "0px none #000",
            cursorborderradius: "0px",
            cursoropacitymax: "0.5",
            cursorwidth: "6px",
            autohidemode: false,
            // "top" (non "bottom"): il rail va appena sopra il testo dei destinatari, attaccato al suo
            // bordo superiore, non sotto
            railvalign: "top",
            horizrailenabled: true,
            background: "rgba(255,255,255,0.11)",
            zindex: 98
        });
    } else {
        ns.resize();
    }
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per cercare i colori nell'array field_color
function fill_color_field(field_selected) {
	var field_match = field_color.filter(function(item) {
		return item[0] === field_selected;
	})[0];
	return field_match ? field_match[1] : "";
}
///funzione per colorare riga_tipo_argomento_new in base all'abbinamento (per dicitura) con l'array field_color (setup.js)
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function apply_color_field(field_selected) {
	var $riga = $("#riga_tipo_argomento_new");

	if (typeof field_selected === "undefined" || field_selected === "") {
		field_selected = $riga.attr("data-field") || "";
	}

	$riga.css("background-color", fill_color_field(field_selected));
}
///funzione per colorare le righe_tipo_argomento dei ticket gia' salvati in container_ticket, ognuna in base alla propria destinazione
//////////////////////////////////////////////////////////////////////////////////////////////////////////////

function applica_colore_righe_salvate() {
	$("#lista_ticket .riga_tipo_argomento").each(function() {
		$(this).css("background-color", fill_color_field($(this).text().trim()));
	});
}
////////////////////////////////////////////////////////////////////////////////////////////
//FUNZIONE PER APRIRE LA DROPDOWN DEI SETTORI
function apri_field_dropdown(e) {
	if (ticket_new != 1) return;
	e.stopPropagation();

	var $dd = $("#field_dropdown");
	if ($dd.length === 0) return;

	if ($dd.is(":visible")) {
		chiudi_field_dropdown();
		return;
	}

	$dd.css("display", "block");
	


	$(document).off("click.field_dropdown").on("click.field_dropdown", function(ee) {
		if (!$(ee.target).closest("#riga_tipo_argomento_new, #field_dropdown").length) {
			chiudi_field_dropdown();
		}
	});
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		
function chiudi_field_dropdown() {
	$("#field_dropdown").hide();
	$(document).off("click.field_dropdown");
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		
//FUNZIONE PER SELEZIONAR I FIELD DEI DROPDOWN
function seleziona_field(e, field) {
	e.stopPropagation();
	var $label = $("#riga_tipo_argomento_new");
	$label.contents().filter(function(){ return this.nodeType === 3; }).first().replaceWith(field);
	$label.attr("data-field", field);
	apply_color_field(field);
	chiudi_field_dropdown();
	generate_state();
	show_btn_save_ticket();
}
///////////////////////////////////////////////////////////////////////////////////////////////////////	
var giorno_filtro_ticket_attivo = null;
		// data del ticket (campo [3], formato yyyy-mm-dd) come oggetto Date, a mezzanotte
		function data_ticket_obj(riga) {
			  var parti = riga[3].split("-");
			  return new Date(parseInt(parti[0],10), parseInt(parti[1],10)-1, parseInt(parti[2],10));
		}
		function trova_ticket_max_min(giorno) {

			  var arr = Ticket;
			  if (!arr || arr.length === 0) return null;

			  let indiceMax = 0;
			  let indiceMin = 0;

			  for (let i = 1; i < arr.length; i++) {
				if (data_ticket_obj(arr[i]) > data_ticket_obj(arr[indiceMax])) {
				  indiceMax = i;
				}
				if (data_ticket_obj(arr[i]) < data_ticket_obj(arr[indiceMin])) {
				  indiceMin = i;
				}
			  }
				ticket_max_day = data_ticket_obj(arr[indiceMax]);
				ticket_min_day = data_ticket_obj(arr[indiceMin]);

			  // riclicco lo stesso giorno gia' attivo: rimuovo il filtro
			  if (giorno_filtro_ticket_attivo === giorno) {
				  giorno_filtro_ticket_attivo = null;
				  $("#top_menu_ticket .filter_number_day").removeClass("filter_number_day_selected");
				  ticket_filtrati = Ticket;
				  populate_ticket_page();
				  return;
			  }

			  giorno_filtro_ticket_attivo = giorno;
			  $("#top_menu_ticket .filter_number_day").removeClass("filter_number_day_selected");
			  $("#day" + giorno).addClass("filter_number_day_selected");

			  // giorno selezionato: mese/anno attualmente mostrati nella barra dei giorni
			  // (puo' non essere il mese corrente, se si e' scrollato avanti/indietro)
			  var data_selezionata = new Date(current_year_display, current_month_display, giorno);

			  // tengo solo i ticket con data (campo [3]) precedente al giorno selezionato
			  ticket_filtrati = [];
			  for (var x = 0; x < arr.length; x++) {
				  if (data_ticket_obj(arr[x]) < data_selezionata) {
					  ticket_filtrati.push(arr[x]);
				  }
			  }

			  // ordine decrescente: dal piu' recente (appena prima della data selezionata) al piu' vecchio
			  ticket_filtrati.sort(function(a, b) {
				  return data_ticket_obj(b) - data_ticket_obj(a);
			  });

			  populate_ticket_page();
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
var visible_days = 10;
var day_start = 0;
// mese/anno attualmente mostrati nella barra dei giorni (0-based come Date.getMonth());
// cambiano quando si scrolla oltre l'inizio/fine del mese corrente
var current_month_display = new Date().getMonth();
var current_year_display = new Date().getFullYear();
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
function orders_ticket(arr, campo) {
	current_month_display = new Date().getMonth();
	current_year_display = new Date().getFullYear();
	day_start = 0;
	// filtro a pillole-giorno (build_days_for_month/show_range_days) dismesso: il range dei ticket in
	// scadenza si sceglie ora con lo slider #procione
	crea_slider();
}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
function get_days_container_base_left() {
    return parseFloat($("#top_menu_ticket").css("left")) + 81 -20;
}
var days_scroll_step = 64;

// richiamata dal resize della finestra: riallinea subito (senza fade) i giorni
// attualmente visibili al nuovo left di top_menu_ticket, senza cambiare quali giorni
// sono mostrati
function reposition_visible_days() {
    var base_left = get_days_container_base_left();
    $("#top_menu_ticket .filter_number_day:visible").each(function(i) {
        $(this).css("left", base_left + i * days_scroll_step);
    });
}

function show_range_days() {
    var $days = $("#top_menu_ticket .filter_number_day");

    // dissolvo i giorni attualmente visibili, poi riposiziono e mostro i nuovi
    // (promise/done invece della callback di fadeOut, che scatterebbe una
    // volta per ogni elemento del gruppo)
    $days.filter(":visible").stop(true, true).fadeOut(200).promise().done(function() {
        position_and_show_current_page();
    });
}

// riposiziona negli stessi slot fissi (stessa "left") e mostra con fadeIn i giorni
// della pagina corrente (day_start..day_start+visible_days), cosi' il blocco non si
// sposta mai a schermo, qualunque sia il giorno/mese reale che rappresentano
function position_and_show_current_page() {
    var $days = $("#top_menu_ticket .filter_number_day");
    var $visible = $days.slice(day_start, day_start + visible_days);
    var base_left = get_days_container_base_left();

    $visible.each(function(i) {
        $(this).css("left", (base_left + i * days_scroll_step) + "px");
    });
    $visible.stop(true, true).fadeIn(200);
}

//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
///funzione per scrollare i giorni a sinistra di un blocco di 10; al bordo del mese
///passa al mese precedente mostrandone l'ultima pagina di giorni
function scroll_days_left() {

	if (day_start > 0) {
        day_start -= visible_days;
        if (day_start < 0) {
            day_start = 0;
        }
        show_range_days();
        return;
    }

    // sono gia' alla prima pagina del mese: vado al mese precedente
    current_month_display--;
    if (current_month_display < 0) {
        current_month_display = 11;
        current_year_display--;
    }

    $("#top_menu_ticket .filter_number_day").filter(":visible").stop(true, true).fadeOut(200).promise().done(function() {
        build_days_for_month(current_year_display, current_month_display);
        var total_days = $("#top_menu_ticket .filter_number_day").length;
        // mostro l'ultima pagina del mese precedente, per continuita' con i giorni gia' visti
        day_start = Math.floor((total_days - 1) / visible_days) * visible_days;
        position_and_show_current_page();
    });
}
//////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
//funzioni per scrollare i giorni a destra di un blocco di 10; al bordo del mese
//passa al mese successivo mostrandone la prima pagina di giorni
function scroll_days_right() {
	var total_days = $("#top_menu_ticket .filter_number_day").length;

     if (day_start + visible_days < total_days) {
        day_start += visible_days;
        show_range_days();
        return;
 }

    // sono gia' all'ultima pagina del mese: vado al mese successivo
    current_month_display++;
    if (current_month_display > 11) {
        current_month_display = 0;
        current_year_display++;
    }

    $("#top_menu_ticket .filter_number_day").filter(":visible").stop(true, true).fadeOut(200).promise().done(function() {
        build_days_for_month(current_year_display, current_month_display);
        day_start = 0;
        position_and_show_current_page();
    });
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//funzione per creare e popolare i ticket
// Corrispondenza campi tabella Ticket -> indici dell'array riga (vedi query PHP che valorizza Ticket):
// 0 ID, 1 titolo_ticket, 2 descrizione_ticket, 3 data, 4 remind_data,
// 5 stato, 6 destinazione, 7 destinatari, 8 gravita, 9 risposte, 10 mail_reminder, 11 chiusura
function populate_ticket_page() {

	// icone di gravita': stesse svg presenti dentro #selector_gravity (div ticket_info/ticket_disaster/ticket_alarm/ticket_emergency)
	var icon_gravita_info = '<svg id="" style="padding-top: 10px; margin-right: 2px;" xml:space="preserve" width="60px" height="70px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 3.09 6.65" fill="#C7C7C7"><path id="icon_fire_svg_path" d="M0.96 2.73c0.11,0.23 -0.1,0.66 -0.19,0.9 -0.11,0.3 -0.19,0.55 -0.29,0.85 -0.15,0.43 -0.49,1.42 -0.25,1.84 0.32,0.55 1.14,0.32 1.64,0 0.13,-0.09 1.28,-0.98 1.09,-1.2 -0.19,-0.24 -0.57,0.38 -0.83,0.49 -0.47,0.2 -0.1,-0.78 -0.05,-0.93 0.11,-0.35 0.22,-0.71 0.33,-1.07 0.11,-0.35 0.29,-0.8 0.11,-1.17 -0.14,-0.31 -0.5,-0.47 -0.95,-0.45 -0.74,0.04 -1.82,0.9 -1.52,1.13 0.25,0.19 0.43,-0.51 0.91,-0.39z"/><path d="M2.03 0.02c-1.14,0.28 -0.79,1.95 0.37,1.72 0.42,-0.08 0.79,-0.5 0.67,-1.05 -0.09,-0.41 -0.52,-0.79 -1.04,-0.67z"/></svg>';

	var icon_gravita_disaster = '<svg id="icon_alarm_svg" style="margin-top: 12px;" xml:space="preserve" width="79px" height="63px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 12.09 11.24" fill="#C7C7C7"><path id="icon_fire_svg_path" d="M5.89 0.95c0.76,-0.15 1.01,0.64 1.3,1.13 0.37,0.65 3.85,6.9 3.92,7.1 0.12,0.37 -0.05,0.72 -0.23,0.89 -0.27,0.25 -0.57,0.23 -1.02,0.23l-6.09 0c-0.5,0 -2.03,0.08 -2.37,-0.1 -0.23,-0.12 -0.47,-0.39 -0.46,-0.77 0.01,-0.29 0.24,-0.63 0.36,-0.85 0.29,-0.52 0.58,-1.05 0.87,-1.56 1.03,-1.82 2.03,-3.72 3.06,-5.51 0.16,-0.29 0.29,-0.48 0.66,-0.56zm6.18 8.76c0.13,-0.83 -0.44,-1.53 -0.75,-2.12 -0.33,-0.63 -0.7,-1.25 -1.04,-1.87 -0.35,-0.64 -0.69,-1.25 -1.05,-1.88 -0.35,-0.62 -0.67,-1.24 -1.03,-1.85 -0.16,-0.27 -0.64,-1.22 -0.8,-1.39 -0.42,-0.43 -0.95,-0.67 -1.61,-0.58 -0.22,0.03 -0.37,0.08 -0.55,0.17 -0.09,0.04 -0.15,0.08 -0.24,0.14 -0.11,0.08 -0.08,0.06 -0.18,0.16 -0.09,0.1 -0.1,0.08 -0.18,0.19 -0.32,0.46 -1.64,2.93 -1.96,3.48 -0.34,0.61 -0.69,1.24 -1.04,1.87 -0.33,0.63 -0.71,1.25 -1.04,1.88 -0.35,0.68 -0.84,1.23 -0.46,2.2 0.3,0.78 0.98,1.12 1.78,1.12 1.94,0 3.89,0 5.83,0 0.5,0 2.56,0.04 2.9,-0.03 0.73,-0.15 1.3,-0.72 1.42,-1.49z"/> <path class="fil0" d="M5.85 2.67c-1,0.23 -0.66,1.39 -0.56,2.4 0.05,0.5 0.08,0.98 0.13,1.48 0.05,0.49 0.25,0.93 0.83,0.77 0.44,-0.13 0.43,-0.65 0.47,-1.15 0.05,-0.49 0.09,-1 0.13,-1.48 0.04,-0.42 0.15,-1.08 0.03,-1.47 -0.13,-0.43 -0.5,-0.68 -1.03,-0.55z"/> <path class="fil0" d="M5.9 7.97c-1.19,0.23 -0.83,1.96 0.32,1.74 0.42,-0.07 0.79,-0.49 0.7,-1.02 -0.07,-0.43 -0.5,-0.82 -1.02,-0.72z"/></svg>';

	var icon_gravita_alarm = '<svg filter="url(#ombra-esterna)" id="icon_fire_svg" style="margin-top: 9px; margin-left: -2px;" xml:space="preserve" width="47px" height="47px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 4.06 5.97" fill="#C7C7C7"><path id="icon_fire_svg_path" d="M1.33 0c0.01,0.04 0.03,0.06 0.04,0.09 0.28,0.5 0.38,1.11 0.25,1.67 -0.08,0.34 -0.17,0.49 -0.29,0.79 -0.08,0.19 -0.22,0.44 -0.32,0.64 -0.01,0.02 -0.03,0.07 -0.05,0.08 -0.01,-0.04 -0.01,-0.15 -0.01,-0.2 -0.04,-0.28 -0.09,-0.57 -0.25,-0.81 -0.04,-0.06 -0.15,-0.22 -0.19,-0.23 0,0.04 0.01,0.12 0.01,0.17 0,0.04 0,0.12 0,0.16 -0.03,0.28 -0.14,0.56 -0.24,0.81 -0.06,0.17 -0.13,0.35 -0.18,0.52 -0.06,0.19 -0.1,0.38 -0.1,0.6 0,0.23 0.03,0.41 0.1,0.6 0.06,0.16 0.16,0.33 0.25,0.45 0.11,0.14 0.21,0.24 0.34,0.35 0.12,0.09 0.19,0.14 0.31,0.22 0.04,0.02 0.07,0.04 0.11,0.06 -0.01,-0.02 -0.02,-0.03 -0.04,-0.05l-0.11 -0.13c-0.14,-0.19 -0.25,-0.49 -0.25,-0.74 0,-0.29 0.04,-0.45 0.15,-0.68 0.03,-0.07 0.16,-0.28 0.19,-0.29 0.02,0.16 -0.01,0.25 0.04,0.4 0.09,0.3 0.38,0.33 0.47,0.08 0.1,-0.24 -0.03,-0.6 0.26,-1.07 0.05,-0.08 0.12,-0.19 0.18,-0.25 0.04,-0.04 0.07,-0.07 0.11,-0.11 0.02,-0.02 0.1,-0.1 0.12,-0.1 0.01,0.12 -0.08,0.28 0,0.77 0.04,0.27 0.32,1.03 0.69,0.93 0.19,-0.06 0.25,-0.33 0.25,-0.57 0.02,0 0.02,0.02 0.03,0.04l0.07 0.16c0.2,0.5 0.17,1.09 -0.18,1.51 -0.02,0.03 -0.06,0.06 -0.06,0.08 0.1,-0.04 0.29,-0.18 0.38,-0.26 0.11,-0.1 0.2,-0.19 0.3,-0.32 0.18,-0.25 0.32,-0.56 0.34,-0.94 0.04,-0.51 -0.1,-1.12 -0.35,-1.55 -0.03,-0.05 -0.22,-0.34 -0.28,-0.36 0.02,0.11 0.05,0.17 0.07,0.37 0.01,0.14 0.01,0.28 -0.03,0.4 -0.1,0.33 -0.38,0.35 -0.49,0.18 -0.11,-0.17 0,-0.52 0.03,-0.76 0.06,-0.53 -0.04,-0.98 -0.31,-1.42 -0.13,-0.21 -0.23,-0.33 -0.39,-0.5 -0.07,-0.08 -0.15,-0.15 -0.22,-0.22 -0.02,-0.02 -0.03,-0.03 -0.06,-0.05 -0.09,-0.09 -0.33,-0.27 -0.43,-0.34 -0.05,-0.04 -0.22,-0.17 -0.26,-0.18z"/></svg>';

	var icon_gravita_emergency = '<svg class="icon_gravity_svg" style="margin-top: 0px; padding-top: 8px; padding-left: 3px;" width="70px" height="70px" viewBox="0 0 24 24" fill="#C7C7C7"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>';

	var mesi = ["GEN","FEB","MAR","APR","MAG","GIU","LUG","AGO","SET","OTT","NOV","DIC"];

	var dati = (typeof ticket_filtrati !== "undefined" && Array.isArray(ticket_filtrati)) ? ticket_filtrati : ((typeof Ticket !== "undefined" && Array.isArray(Ticket)) ? Ticket : []);

	var template_ticket = "";

	for (var x = 0; x < dati.length; x++) {
		var riga = dati[x] || [];

		var id_ticket         = riga[0];
		var titolo_ticket      = riga[1] || "";
		var descrizione_ticket = riga[2] || "";
		var data_ticket        = riga[3] || "";
		var remind_data        = riga[4] || "";
		var stato_ticket       = riga[5] || "";
		var destinazione       = riga[6] || "";
		var destinatari        = riga[7] || "";
		var gravita            = parseInt(riga[8], 10) || 0;
		var risposte           = riga[9] || "";
		var mail_reminder      = riga[10] || "";
		var chiusura           = riga[11] || "";

		// blocco data: giorno/mese/anno presi da "data", giorni residui calcolati su "remind_data" (se presente) altrimenti su "data"
		var giorno = "", mese = "", anno = "", diff_label = "";
		var data_obj = data_ticket ? new Date(data_ticket) : null;
		if (data_obj && !isNaN(data_obj.getTime())) {
			giorno = data_obj.getDate();
			mese = mesi[data_obj.getMonth()];
			anno = data_obj.getFullYear();
		}
		var data_riferimento = remind_data || data_ticket;
		var data_diff_obj = data_riferimento ? new Date(data_riferimento) : null;
		if (data_diff_obj && !isNaN(data_diff_obj.getTime())) {
			var oggi = new Date();
			oggi.setHours(0,0,0,0);
			data_diff_obj.setHours(0,0,0,0);
			var diff_giorni = Math.abs((data_diff_obj - oggi) / 86400000);
			diff_label = diff_giorni + " GIORN" + (Math.abs(diff_giorni) === 1 ? "O" : "I");
			
		}

		// gravita (int): determina il colore/livello del blocco di avviso
		var classe_gravita = "cont_warning_ticket_info";
		if (gravita >= 3) classe_gravita = "cont_warning_ticket_alarm";
		else if (gravita === 2) classe_gravita = "cont_warning_ticket_warning";

		// icona coerente con quella scelta in #selector_gravity (stessa corrispondenza usata da select_gravity):
		// 1 = ticket_info, 2 = ticket_disaster, 3 = ticket_alarm, 4 = ticket_emergency
		var icona_gravita;
		if (gravita === 1) icona_gravita = icon_gravita_info;
		else if (gravita === 2) icona_gravita = icon_gravita_disaster;
		else if (gravita === 3) icona_gravita = icon_gravita_alarm;
		else if (gravita === 4) icona_gravita = icon_gravita_emergency;
		else icona_gravita = icon_gravita_info;

		// destinatari: elenco testuale separato da virgola -> tag singoli
		var tag_destinatari = "";
		if (destinatari) {
			destinatari.split(",").forEach(function(nome) {
				nome = nome.trim();
				if (nome) tag_destinatari += '<span class="tag_nome_tecnico">' + escapeHtml(nome) + '</span>';
			});
		}

		// risposte: una riga_answer per ogni elemento della stringa "riga|riga|..." salvata da send_answer
		contatore_risposte = conta_risposte(risposte);
        var classe_alert_ticket = "";
        var classe_alert_giorni = "";
		var classe_alert_day = "";
		var classe_alert_month = "";
		var classe_alert_year = "";
		var classe_alert_diff = "";


		if(diff_giorni >= trigger_alarm_ticket) {
		classe_alert_ticket = "cont_data_ticket_alert";
		classe_alert_giorni = " cont_data_diff_pulse ";
		classe_alert_day = " class_style_date";
		classe_alert_month = " class_style_date";
		classe_alert_year = " class_style_date";
		classe_alert_diff = " class_style_date";
		} else {
		classe_alert_ticket = "";
		classe_alert_giorni = "";
		classe_alert_day = "";
		classe_alert_month = "";
		classe_alert_year = "";
		classe_alert_diff = "";
		}
		
		template_ticket += '<div id="riga_ticket_' + id_ticket + '" class="riga_ticket ombra_elementi_ticket" data-stato="' + (stato_ticket) + '" data-chiusura="' + (chiusura) + '" data-mail-reminder="' + (mail_reminder) + '" onclick="cliccato_ticket(\'' + id_ticket + '\')" onmouseover="sopra_riga_ticket(\'' + id_ticket + '\')" onmouseout="fuori_riga_ticket(\'' + id_ticket + '\')">'
			+ '<div id="riga_ticket_date_' + id_ticket + '" class="cont_data_ticket ' + classe_alert_ticket + '"><div class="cont_data_day' + classe_alert_day + '">' + giorno + '</div><div class="cont_data_month' + classe_alert_month + '">' + mese + '</div><div class="cont_data_year' + classe_alert_year + '">' + anno + '</div><div class="cont_data_diff' + classe_alert_diff + classe_alert_giorni +'">' + parseInt(diff_label) + '</div></div>'
			+ '<div id="riga_nome_' + id_ticket + '" class="riga_ticket_nome">' + (titolo_ticket) + '</div>'
			+ '<div id="ticket_warning_' + id_ticket + '" class="cont_warning_ticket ' + classe_gravita + '">' + icona_gravita + '</div>'
			+ '<div id="riga_infobar_' + id_ticket + '" class="riga_ticket_infobar"><div id="riga_ticket_stato_' + id_ticket + '" class="riga_ticket_stato">' + escapeHtml(stato_ticket) + '</div>' + tag_destinatari + '</div>'
			+ '<div id="riga_tipo_argomento_' + id_ticket + '" class="riga_tipo_argomento">' + (destinazione) + '</div>'
			+ '<div id="riga_ticket_reply_' + id_ticket + '" class="cont_reply_ticket"><div class="cont_numero_reply">' + contatore_risposte + '</div><div class="cont_label_RISPOSTE_ticket">RISPOSTE</div></div>'
			+ '<div id="ticket_messaggio_' + id_ticket + '" class="riga_ticket_messaggio"><span>' + (descrizione_ticket) + '</span></div>'
			+ '<div id="riga_ticket_over_' + id_ticket + '" onclick="cliccato_ticket(\'' + id_ticket + '\')"></div>'
			+ '</div>';
	}

	// ricostruendo l'HTML di #lista_ticket si perde anche #modal_dropdown_ticket_new
	// (viene ricreato ex novo, nascosto): se il pannello "aggiungi ticket" era aperto
	// prima del rebuild lo si ripristina subito dopo, come fatto per #modal_dropdown_warehouse.
	var modal_ticket_visibile = (ticket_new == 1);

	$("#lista_ticket").html(template_ticket + '<div id="modal_dropdown_ticket_new_base" class=""></div><div id="modal_dropdown_ticket_new" class="all_blur"></div><div id="container_chat" class="chat_container"><div id="chat_list" class="list_chat"><div id="btn_archive_ticket" class="btn_archive" onclick="archive_tickets()"><div id="title_archive_container">ARCHIVIA</div><div id="icon_archive"><svg id="archive_storage" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 90 120" width="90" height="120" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="10" width="24" height="104" rx="3"/><rect x="10" y="16" width="16" height="20" rx="2"/><line x1="8" y1="50" x2="28" y2="50"/><line x1="8" y1="70" x2="28" y2="70"/><circle cx="18" cy="96" r="5"/><rect x="33" y="10" width="24" height="104" rx="3"/><rect x="37" y="16" width="16" height="20" rx="2"/><line x1="35" y1="50" x2="55" y2="50"/><line x1="35" y1="70" x2="55" y2="70"/><circle cx="45" cy="96" r="5"/><rect x="60" y="10" width="24" height="104" rx="3"/><rect x="64" y="16" width="16" height="20" rx="2"/><line x1="62" y1="50" x2="82" y2="50"/><line x1="62" y1="70" x2="82" y2="70"/><circle cx="72" cy="96" r="5"/></svg></div></div><div id="btn_remind_' + id_ticket + '" class="riga_remind" onclick="remind_ticket()"><div id="icon_remind" class="remind_image"></div><div id="title_remind">RICORDA</div></div><div id="chat_answers_scroll"></div><div id="btn_answer_chat" onclick="add_answer()">RISPONDI</div><div id="texture_buttons"><div id="texture_1" class="texture_square" data-bg-color="rgb(204 158 101 / 74%)" data-bg-image=\'url("img/pngtree-cork-board-texture-clipboard-backdrop-information-photo-image_14314682.png")\' onclick="change_texture_chat(this.id)"></div><div id="texture_2" class="texture_square" data-bg-color="rgb(201 197 197 / 74%)" data-bg-image=\'url("img/dipinto-a-mano-di-fondo-acquerello_24972-1199.png")\' onclick="change_texture_chat(this.id)"></div><div id="texture_3" class="texture_square" data-bg-color="rgb(34 33 33 / 80%)" data-bg-image=\'url("img/sfondo_scuro_chat.png")\' onclick="change_texture_chat(this.id)"></div></div><div id="btn_send_message" onclick="send_answer()"><div id="freccia_send_message"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="30" height="30" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><g class="freccia_send_scorri"><path d="M-6 8 L1 15 L-6 22"/><path d="M4 8 L11 15 L4 22"/><path d="M14 8 L21 15 L14 22"/><path d="M24 8 L31 15 L24 22"/></g></svg></div>INVIO</div><div id="btn_cancel_line_answer" onclick="cancel_answer()">	<svg id="delete_chat_answer_svg" filter="url(#ombra-esterna)" xmlns="http://www.w3.org/2000/svg" height="57px" viewBox="0 -960 960 960" width="57px" fill="#E7E7E7"><path id="delete_consumer_svg_path" d="M261-120q-24.75 0-42.37-17.63Q201-155.25 201-180v-570h-41v-60h188v-30h264v30h188v60h-41v570q0 24-18 42t-42 18H261Zm438-630H261v570h438v-570ZM367-266h60v-399h-60v399Zm166 0h60v-399h-60v399ZM261-750v570-570Z"/></svg></div></div></div>');
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	applica_colore_righe_salvate();
	// fontsize di cont_numero_reply: ridotto se le risposte superano i 99 caratteri
	for (var y = 0; y < dati.length; y++) {
		decrease_size_carachter(dati[y][9] || "", dati[y][0]);
	}
	// i ticket gia' chiusi (stato CHIUSO) vengono spostati nella lista archiviati con template_archived_tickets
	var template_archived_tickets = "";
	$("#lista_ticket .riga_ticket").filter(function() {
		return String($(this).attr("data-stato")).toUpperCase() === "CHIUSO";
	}).each(function() {
		template_archived_tickets += this.outerHTML;
	}).remove();
	$("#lista_ticket_archiviati .riga_ticket").remove();
	$("#lista_ticket_archiviati").append(template_archived_tickets);
	colora_ticket_archiviati();
	attiva_nicescroll_archiviati();

	if (modal_ticket_visibile) {
		$("#modal_dropdown_ticket_new").show();
		$("#add_ticket").hide();
	} else {
		attiva_nicescroll_ticket();
	}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per aprire la chat dentro i ticket e isolare il ticket selezionato da altri cosi da vedere solo la sua chat
// ticket aperto: riga, chat, pulsante X e pulsanti RISPONDI/ARCHIVIA formano un unico gruppo.
// Il gruppo e' ancorato a container_ticket (come gli altri elementi, quindi segue il ridimensionamento
// della finestra) e si sposta anche trascinando la riga o la chat.

var aperto_det_ticket = 0;
var aperto_container_chat = 0; // 1 = container_chat aperto
var answer_opened = 0; // 1 = e' stata aggiunta una risposta in composizione
var placeholder_mittente = "MITTENTE", placeholder_messaggio = "MESSAGGIO"; // testi iniziali di una riga_answer appena aggiunta
var placeholder_destinatario = "RICEVENTE"; // testo iniziale (nessun destinatario scelto) del badge select_recipient_message
var ticket_corrente = null;
var ticket_pos_originale = null; // posizione della riga in lista prima dell'apertura (per la chiusura senza salti)
var ticket_aperto_da_archiviati = false; // true se il ticket aperto proviene dalla vista ARCHIVIATI (#lista_ticket e' nascosta e va mostrata per far vedere container_chat/modal, che sono suoi figli)

// posizioni finali del gruppo ticket aperto (riga in alto, chat sotto, X a destra della riga a 7px)
function calcola_pos_ticket_aperto(idx) {
	var $riga = $("#riga_ticket_" + idx);
	var left = parseInt($("#container_ticket").css("left")) + 7;
	var ticketTop = 37;
	return {
		left: left,
		ticketTop: ticketTop,
		chatTop: ticketTop + $riga.outerHeight() + 10,
		closeLeft: left + $riga.outerWidth() + 7
	};
}
// posizione di arrivo di RICORDA (riga_remind + icon_remind + title_remind): centrato in larghezza
// sulla colonna di ARCHIVIA (solo il left dipende da ARCHIVIA) e con il top allineato al top del
// ticket aperto (ticketTop di calcola_pos_ticket_aperto). Prima il top era "top di ARCHIVIA - 641":
// quando ARCHIVIA saliva per una finestra piu' bassa, RICORDA finiva sopra il ticket (top negativo).
// Solo calcolo, nessuna scrittura sul DOM (vedi posiziona_btn_remind).
function calcola_pos_btn_remind() {
	var $btn_archive_ticket = $("#btn_archive_ticket");
	var $riga_remind = $(".riga_remind");
	if ($riga_remind.length === 0) return null;
	return {
		left: parseFloat($btn_archive_ticket.css("left")) + ($btn_archive_ticket.outerWidth() - $riga_remind.outerWidth()) / 2,
		top: calcola_pos_ticket_aperto(ticket_corrente).ticketTop
	};
}
// applica a riga_remind/icon_remind/title_remind la posizione calcolata da calcola_pos_btn_remind();
// "left" e' opzionale e serve a cliccato_ticket()/close_ticket() per lo scrollLeft di comparsa/
// scomparsa (valore diverso dal left finale durante l'animazione). icon_remind e title_remind sono
// position:fixed indipendenti (non seguono il flex del genitore .riga_remind), quindi vanno
// riposizionati esplicitamente con lo stesso offset con cui sono calibrati nel CSS rispetto a
// riga_remind (+8/+8 e +8/+123)
function posiziona_btn_remind(pos, left) {
	if (!pos) return;
	if (left === undefined) left = pos.left;
	$(".riga_remind").css({"left": left, "top": pos.top});
	$("#icon_remind").css({"left": left + 8, "top": pos.top + 8});
	$("#title_remind").css({"left": left + 8, "top": pos.top + 123});
}
// posizione di arrivo di ARCHIVIA: il top iniziale e' quello scritto da posiziona_ticket_aperto_btn
// (chiamata prima, in cliccato_ticket), ma li' e' un valore fisso (678) che non si aggiorna mai da solo.
// Per seguire la finestra anche quando si restringe dal basso, lo ricalcolo qui in base al "fondo" utile
// della finestra - la stessa formula gia' usata per container_ticket/container_chat (altezza_client - 7
// - bottom_bar_menu.height() - 77) - mantenendo costante il margine fra ARCHIVIA e quel fondo: il margine
// si legge una sola volta dalla posizione scritta da posiziona_ticket_aperto_btn, poi si riusa per tenere
// ARCHIVIA sempre alla stessa distanza dal fondo invece che fermo sul top assoluto.
var margine_fondo_btn_archive = null;

function calcola_pos_btn_archive() {
	var $btn_archive_ticket = $("#btn_archive_ticket");
	if ($btn_archive_ticket.length === 0) return null;
	var fondo = window.innerHeight - 7 - parseInt($("#bottom_bar_menu").css("height")) - 77;
	if (margine_fondo_btn_archive === null) {
		margine_fondo_btn_archive = fondo - (parseFloat($btn_archive_ticket.css("top")) + $btn_archive_ticket.outerHeight());
	}
	return {
		left: parseFloat($btn_archive_ticket.css("left")),
		top: fondo - margine_fondo_btn_archive - $btn_archive_ticket.outerHeight()
	};
}
///funzione per posizionare btn_archive: applica a btn_archive_ticket e ai suoi componenti interni
// (title_archive_container, icon_archive) la posizione calcolata da calcola_pos_btn_archive(); "left" e'
// opzionale e serve a cliccato_ticket() per lo scrollLeft di comparsa (valore diverso dal left finale
// durante l'animazione)
function posiziona_btn_archive(pos, left) {
	if (!pos) return;
	if (left === undefined) left = pos.left;
	$("#btn_archive_ticket").css({"left": left, "top": pos.top});
	$("#title_archive_container").css({"top": pos.top});
	$("#icon_archive").css({"top": pos.top});
}
//////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////
// posizione di arrivo di TEXTURE_BUTTONS e dei suoi 3 quadrati (texture_1/2/3, position:fixed
// indipendenti dal genitore come icon_remind/title_remind): ancorato direttamente a CONTAINER_CHAT
// a 20px fissi dal suo bordo destro, stesso top del container, cosi' segue la chat ad ogni
// cambio_dimensione_finestra invece di restare fermo sui valori statici del CSS. I 3 quadrati
// mantengono dentro texture_buttons lo stesso offset fisso (11/11, 11/70, 11/129) della disposizione
// originale in CSS, sempre ricalcolato da zero (nessuna cache): un calcolo fatto mentre container_chat
// era ancora nascosto (display:none, quindi outerWidth 0) restava sbagliato per sempre con la vecchia
// cache basata su ARCHIVIA, rendendo invisibile il gruppo.
var id_texture_buttons = ["texture_buttons", "texture_1", "texture_2", "texture_3"];
var offset_texture_buttons = {
	"texture_buttons": { left: 0, top: 0 },
	"texture_1": { left: 11, top: 11 },
	"texture_2": { left: 11, top: 70 },
	"texture_3": { left: 11, top: 129 }
};
function calcola_pos_texture_buttons() {
	var $container_chat = $("#container_chat");
	if ($container_chat.length === 0) return null;
	var base_left = parseFloat($container_chat.css("left")) + $container_chat.outerWidth() + 20;
	var base_top = parseFloat($container_chat.css("top"));
	var pos = {};
	for (var i = 0; i < id_texture_buttons.length; i++) {
		var off = offset_texture_buttons[id_texture_buttons[i]];
		pos[id_texture_buttons[i]] = {
			left: base_left + off.left,
			top: base_top + off.top
		};
	}
	return pos;
}
// applica a texture_buttons/texture_1/2/3 le posizioni calcolate da calcola_pos_texture_buttons();
// "deltaLeft" e' opzionale e serve a cliccato_ticket() per lo scrollLeft di comparsa (vedi sotto):
// si somma al left finale di ciascun elemento, stesso valore per tutti cosi' il gruppo si muove
// rigidamente senza alterare la spaziatura reciproca, e vale 0 (gruppo nella posizione finale) se omesso
function posiziona_texture_buttons(pos, deltaLeft) {
	if (!pos) return;
	if (deltaLeft === undefined) deltaLeft = 0;
	for (var i = 0; i < id_texture_buttons.length; i++) {
		var p = pos[id_texture_buttons[i]];
		if (p) $("#" + id_texture_buttons[i]).css({"left": p.left + deltaLeft, "top": p.top});
	}
}
// ANNULLA ancorato all'inizio (prima riga) di testo_risposta_new: il suo top in pagina non cambia quando il
// testo va a capo (l'elemento cresce verso il basso in flusso normale), quindi va ricalcolato spesso (ad ogni
// carattere digitato, non solo quando il gruppo ticket si sposta) cosi' il valore risulta sempre lo stesso finche'
// non cambia davvero la posizione della riga (scroll, trascinamento, resize) - il pulsante quindi non scende mai
// per il solo fatto che il messaggio ha piu' righe
function posiziona_btn_cancel_line_answer() {
	var $testo_new = $("#testo_risposta_new");
	if (!$testo_new.length) return;
	var rt = $testo_new[0].getBoundingClientRect();
	$("#btn_cancel_line_answer").css("top", rt.top -13);
	var $ultima = $("#chat_answers_scroll .answer_item").last();
	if ($ultima.length) {
		var r = $ultima[0].getBoundingClientRect();
		$("#btn_cancel_line_answer").css("left", r.right + 65 - 840);
	}
}
// DELETE_ARCHIVED_TICKET ancorato a CONTAINER_CHAT: a destra con lo stesso offset di TEXTURE_BUTTONS,
// ma in basso (bordo inferiore allineato al bordo inferiore della chat) invece che in alto - visibile
// solo se il ticket aperto proviene dalla vista ARCHIVIATI (vedi cliccato_ticket)
function posiziona_delete_archived_ticket(chat_top) {
	if (!ticket_aperto_da_archiviati) return;
	var $container_chat = $("#container_chat");
	var $delete_archived_ticket = $("#delete_archived_ticket");
	if ($container_chat.length === 0 || $delete_archived_ticket.length === 0) return;
	if (chat_top === undefined) chat_top = parseFloat($container_chat.css("top"));
	$delete_archived_ticket.css({
		"left": parseFloat($container_chat.css("left")) + $container_chat.outerWidth() + 20,
		"top": chat_top + $container_chat.outerHeight() - $delete_archived_ticket.outerHeight()
	});
}
// i pulsanti RISPONDI/ARCHIVIA seguono container_chat (chat_top = top corrente della chat)
function posiziona_ticket_aperto_btn(pos, chat_top) {
	if (chat_top === undefined) chat_top = pos.chatTop;
	var btn_top = chat_top + $("#container_chat").outerHeight() + 6;
	var chat_w = $("#container_chat").outerWidth();
	// delete_archived_ticket segue container_chat (destra/fondo) ad ogni step di apertura/resize
	posiziona_delete_archived_ticket(chat_top);
	// entrambi sotto il container: RISPONDI centrato, ARCHIVIA allineato al bordo destro
	$("#btn_archive_ticket").css({"top": 590, "left": pos.left + chat_w - $("#btn_archive_ticket").outerWidth() -855});
	posiziona_btn_restore();
	//////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////
	$("#btn_send_message").css({"top": 748, "left": pos.left + chat_w - $("#btn_send_message").outerWidth() -855 + 920});
	// ANNULLA ancorato all'inizio di testo_risposta_new (vedi posiziona_btn_cancel_line_answer)
	posiziona_btn_cancel_line_answer();
	$("#btn_answer_chat").css({"top": btn_top + 13, "left": pos.left + (chat_w - $("#btn_answer_chat").outerWidth() - 7) / 2});
	// la barra di scorrimento delle risposte segue il container (trascinamento)
	if ($("#chat_answers_scroll").getNiceScroll().length) $("#chat_answers_scroll").getNiceScroll().resize();
	place_chat_buttons();
	if ($("#btn_send_message").is(":visible")) posiziona_btn_send_message();
}
// INVIO allineato orizzontalmente alla riga_answer nuova (quella in composizione): il suo top si calcola dal
// getBoundingClientRect della riga (centrato), limitato ai bordi di chat_list che la ritaglia con overflow:hidden -
// cosi' se la riga compare in alto il pulsante si posiziona in alto, se in basso in basso.
// ANNULLA invece NON segue piu' questo centro (altrimenti scenderebbe insieme al testo quando va a capo):
// il suo top e' fissato in posiziona_ticket_aperto_btn sull'inizio di testo_risposta_new.
function place_chat_buttons() {
	var $riga = $("#chat_answers_scroll .answer_item").last();
	var $list = $("#chat_list");
	if ($riga.length === 0 || $list.length === 0) return;
	var r = $riga[0].getBoundingClientRect();
	var list = $list[0].getBoundingClientRect();
	var center = Math.max(list.top, Math.min((r.top + r.bottom) / 2, list.bottom));
	var $send = $("#btn_send_message");
	$send.css("top", center - $send.outerHeight() / 2);
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
function verify_open_ticket(idx) {
	// true se il ticket idx e' gia' aperto con container_chat esposto: in tal caso il click va ignorato
	return (aperto_container_chat == 1 && String(ticket_corrente) === String(idx));
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
function cliccato_ticket(idx) {
	// ticket gia' aperto con container_chat esposto: blocco il click, niente riapertura/chiusura
	if (verify_open_ticket(idx)) return;
	// ticket con stato CHIUSO (Ticket[i][5]): si apre comunque, ma senza possibilita' di rispondere
	var ticket_chiuso = false;
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(idx) && String(Ticket[i][5]).toUpperCase() === "CHIUSO") {
			ticket_chiuso = true;
			break;
		}
	}
	// container_chat/modal_dropdown_ticket_new sono generati dentro #lista_ticket (vedi populate_ticket_page):
	// se il ticket arriva dalla vista ARCHIVIATI, #lista_ticket e' display:none e quei figli resterebbero invisibili
	// anche se posizionati correttamente, quindi la mostro - ma le righe ticket normali (.riga_ticket dirette
	// figlie di #lista_ticket) vanno nascoste, altrimenti si sovrappongono/coprono container_chat.
	ticket_aperto_da_archiviati = (archived_ticket_opened == 1);
	if (ticket_aperto_da_archiviati) {
		$("#lista_ticket").show();
		$("#lista_ticket > .riga_ticket").hide();
	}
	$("#container_chat").css("height", 0);
	$("#container_chat").hide();

	if(aperto_det_ticket == 0) {
		ticket_corrente = idx;
				const container = document.getElementById("lista_ticket");
				const element = document.getElementById("riga_ticket_"+idx);
				const containerRect = container.getBoundingClientRect();
				const elementRect = element.getBoundingClientRect();
				// Posizione dell'elemento relativa ai bordi visibili del contenitore
				const elementoTopVisivo = elementRect.top - containerRect.top;
				const elementoLeftVisivo = elementRect.left - containerRect.left;
	var sinistra =	parseInt($("#container_ticket").css("left")) + 7;	
    $("#riga_ticket_" +idx).css("position", "fixed").css("z-index", "100000000").css("top", elementoTopVisivo  + parseInt($("#container_ticket").css("top"))+7).css("left", sinistra);
		ticket_pos_originale = { top: elementoTopVisivo + parseInt($("#container_ticket").css("top")) + 7, left: sinistra };
		// la riga e' gia' position:fixed con top/left assoluti: spostandola nel body resta visibile
		// anche nascondendo #archived_ticket_list (un antenato display:none nasconderebbe anche un fixed)
		if (ticket_aperto_da_archiviati) {
			$("#riga_ticket_" + idx).appendTo("body");
			$("#archived_ticket_list").hide();
			$("#close_tickets_archived").hide();
			$("#title_archived").hide();
			// delete_archived_ticket e' figlio di #archived_ticket_list (appena nascosto sopra): lo sposto
			// nel body, come la riga, per restare visibile; la posizione (a destra di container_chat, in
			// fondo) viene applicata da posiziona_delete_archived_ticket(), chiamata da
			// posiziona_ticket_aperto_btn() durante l'animazione di apertura e ad ogni resize
			$("#delete_archived_ticket").appendTo("body").show();
		}
		$("#filter_tickets").css("z-index", -1);
	$("#modal_dropdown_ticket_new").css("z-index", "900000").css("background-color", "#ece6e191").fadeIn(tempo_transizioni);
	$("#btn_archive_tickets").hide();		
	$("#btn_cancel_line_answer").hide();		
	$("#add_ticket").hide();		
	$("#procione").hide();		
	$("#linguetta_menu_dx").hide();
	$("#lista_ticket").getNiceScroll().remove();
    
		// riga, chat, X e pulsanti formano un gruppo centrato e trascinabile
		var pos = calcola_pos_ticket_aperto(idx);
		// se la finestra cambia dimensione mentre il ticket e' aperto, la riga resta allineata a container_chat
		$( window ).on( "resize", function() {
			 $("#riga_ticket_"+idx).css("left", parseInt($("#container_chat").css("left")))
			} );
		$("#riga_ticket_"+idx).stop(true, true).animate({ top: pos.ticketTop, left: pos.left },{ duration: tempo_transizioni/2, queue: false });
		$("#close_open_ticket").css({"left": pos.closeLeft, "top": pos.ticketTop}).show(); // X allineata in alto alla riga aperta, a 7px dal suo bordo destro
		// la chat sale dal bordo inferiore della finestra fino alla posizione finale; i pulsanti la seguono
		var chat_start = window.innerHeight;
		posiziona_ticket_aperto_btn(pos, chat_start);
		$("#container_chat").stop(true, true).css({"display": "block", "left": pos.left, "top": chat_start}).animate({ top: pos.chatTop},{ duration: tempo_transizioni, queue: false, step: function(now) { posiziona_ticket_aperto_btn(pos, now); }, complete: function() { posiziona_ticket_aperto_btn(pos); } });
		
		var altezza_chat = window.innerHeight - pos.chatTop  -100;

		$("#container_chat").animate({ height: altezza_chat},{ duration: tempo_transizioni *0.97, queue: false, step: function() { posiziona_ticket_aperto_btn(pos, parseFloat($("#container_chat").css("top"))); }, complete: function() { posiziona_ticket_aperto_btn(pos, parseFloat($("#container_chat").css("top"))); } });
	 
		aperto_det_ticket = 1;	
		aperto_container_chat = 1;
		carica_risposte_salvate(idx);
		answer_opened = 0;
		if (ticket_chiuso) {
			// ticket gia' chiuso: niente risposta, niente promemoria, niente ri-archiviazione
			$("#btn_answer_chat").hide();
			$("#btn_archive_ticket").stop(true, true).hide();
			$(".riga_remind, #icon_remind, #title_remind").stop(true, true).hide();
			show_btn_restore();
		} else {
			$("#btn_answer_chat").show();
			// btn_archive_ticket compare con uno scrollLeft, come RICORDA: parte fuori schermo a sinistra
			// e scorre fino alla posizione finale (calcola_pos_btn_archive/posiziona_btn_archive)
			$("#btn_archive_ticket").stop(true, true).show();
			var pos_btn_archive = calcola_pos_btn_archive();
			// RICORDA compare con uno scrollLeft: parte fuori schermo a sinistra e scorre fino alla
			// posizione calcolata su ARCHIVIA (calcola_pos_btn_remind/posiziona_btn_remind)
			var pos_btn_remind = calcola_pos_btn_remind();
			if (pos_btn_remind) {
				// interrompo l'eventuale animate({top:...}) di chiusura ancora in corso (riapertura rapida)
				$(".riga_remind, #icon_remind, #title_remind").stop(true, true);
				var left_remind_fuori = -$(".riga_remind").outerWidth();
				posiziona_btn_remind(pos_btn_remind, left_remind_fuori);
				$({ left: left_remind_fuori }).stop(true, true).animate({ left: pos_btn_remind.left }, {
					duration: tempo_transizioni * 3,
					queue: false,
					step: function(now) { posiziona_btn_remind(pos_btn_remind, now); }
				});
				var left_archive_fuori = -$(".btn_archive").outerWidth();
				posiziona_btn_archive(pos_btn_archive, left_archive_fuori);
				$({ left: left_archive_fuori }).stop(true, true).animate({ left: pos_btn_archive.left }, {
					duration: tempo_transizioni * 3,
					queue: false,
					step: function(now) { posiziona_btn_archive(pos_btn_archive, now); }
				});
			}
		}
		// TEXTURE_BUTTONS compare con uno scrollLeft: parte fuori schermo a destra e scorre fino alla
		// posizione calcolata su CONTAINER_CHAT (calcola_pos_texture_buttons/posiziona_texture_buttons),
		// stessa tecnica di RICORDA ma al contrario (da destra a sinistra). Il delta e' lo stesso per i 4
		// elementi cosi' il gruppo si muove rigidamente e si ferma esattamente nel punto gia' definito per top/left.
		// Letto qui DOPO che container_chat e' gia' display:block con left/top impostati (vedi sopra),
		// altrimenti outerWidth() tornerebbe 0 e il gruppo finirebbe fuori posizione (bug precedente).
		var pos_texture_buttons = calcola_pos_texture_buttons();
		if (pos_texture_buttons) {
			$("#texture_buttons, #texture_1, #texture_2, #texture_3").stop(true, true);
			var delta_texture_fuori = window.innerWidth - pos_texture_buttons["texture_buttons"].left;
			posiziona_texture_buttons(pos_texture_buttons, delta_texture_fuori);
			$({ delta: delta_texture_fuori }).stop(true, true).animate({ delta: 0 }, {
				duration: tempo_transizioni * 3,
				queue: false,
				// ricalcolato ad ogni frame (non il pos_texture_buttons catturato una volta sola sopra)
				// perche' in questo istante CONTAINER_CHAT sta ancora animando il proprio top dal basso
				// dello schermo (vedi l'animate poco sopra): leggere il top una sola volta all'inizio lo
				// avrebbe fissato per sempre fuori dallo schermo, rendendo il gruppo invisibile finche'
				// non arrivava un resize a ricalcolarlo da capo.
				step: function(now) { posiziona_texture_buttons(calcola_pos_texture_buttons(), now); },
				complete: function() { posiziona_texture_buttons(calcola_pos_texture_buttons()); }
			});
		}
		// per un ticket CHIUSO l'ARCHIVIA resta nascosto a prescindere dal numero di risposte
		if (!ticket_chiuso) {
			hide_btn_archive(idx);
		}
		aggiorna_btn_send_message();
		
	} else {
		close_ticket();
//	$("#riga_ticket_" +idx).css("position", "").css("z-index", "").css("top", "").css("left", "")
//	$("#filter_tickets").css("z-index", 150);
//	$("#modal_dropdown_ticket_new").css("z-index", "115").css("background-color", "#ece6e191").fadeOut(tempo_transizioni);
//	$("#btn_archive_tickets").show();		
//	$("#add_ticket").show();		
//	$("#linguetta_menu_dx").show();		
//	$("#container_chat").stop(true, true).hide();
//	aperto_det_ticket = 0;
//	ticket_corrente = null;
	}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////	//////////////////////////////////////////////////////////////////////////////////////////////////////////////
function change_date_archived_ticket($riga, idx) {
	// sostituisce year/month/day di creazione del ticket con la data odierna (giorno di archiviazione) e la mostra sul ticket
	var mesi = ["GEN","FEB","MAR","APR","MAG","GIU","LUG","AGO","SET","OTT","NOV","DIC"];
	// oraserver viene popolato in modo asincrono da carica_ora_server(): se non e' ancora arrivato, non blocco l'archiviazione
	var oggi = new Date((oraserver ? oraserver : Math.floor(Date.now()/1000)) * 1000);

	// cerco gli elementi DENTRO $riga (non con un selettore #id globale): cosi' l'update colpisce sempre
	// lo stesso nodo che poi viene letto con $riga.html() e spostato in #lista_ticket_archiviati, anche se
	// in pagina fosse rimasto un altro nodo con lo stesso id (es. da un rebuild precedente non pulito)
	var $data = $riga.find("#riga_ticket_date_" + idx);
	$data.find(".cont_data_day").text(oggi.getDate());
	$data.find(".cont_data_month").text(mesi[oggi.getMonth()]);
	$data.find(".cont_data_year").text(oggi.getFullYear());
	$data.find(".cont_data_diff").text("");

	// YYYY-MM-DD: usata per aggiornare anche l'array Ticket, cosi' la data di archiviazione resta
	// corretta anche se la lista viene ricostruita in seguito (populate_ticket_page legge Ticket[][3])
	return oggi.getFullYear() + "-" + String(oggi.getMonth()+1).padStart(2,"0") + "-" + String(oggi.getDate()).padStart(2,"0");
}
//////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
//funzione per archiviare i ticket e metterli in container_archived 
function archive_tickets() {
	// il ticket corrente deve essere quello aperto da cliccato_ticket()
	if (aperto_det_ticket != 1 || ticket_corrente === null) return;
	var idx = ticket_corrente;
	var $riga = $("#riga_ticket_" + idx);
	if ($riga.length === 0) return;

	var indice = -1;
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(idx)) { indice = i; break; }
	}
	if (indice === -1) return;
	

	$.ajax({
		url: 'archive_tickets.php',
		type: 'POST',
		contentType: 'application/json; charset=utf-8',
		data: JSON.stringify({ ID: idx, stato: "CHIUSO" }),
		dataType: 'json',
		success: function(response) {
			if (!(response && response.success)) {
				console.error('Errore archiviazione ticket:', response && response.error);
				return;
			}
			Ticket[indice][5] = "CHIUSO";
			Ticket[indice][11] = 1;
			Ticket[indice][3] = change_date_archived_ticket($riga, idx);
			$riga.attr("data-stato", "CHIUSO").attr("data-chiusura", 1);
			$riga.find("#riga_ticket_stato_" + idx).text("CHIUSO");

			// chiudo modal e chat, poi sposto il ticket nella lista archiviati
			$("#modal_dropdown_ticket_new").css("z-index", "115").fadeOut(tempo_transizioni);
			$("#container_chat").stop(true, true).hide();
			$("#close_open_ticket").stop(true, true).hide();
			// nuovo template per il ticket archiviato (senza gli stili inline di posizione), sempre appeso alla lista archiviati
			var template_archived_tickets = '<div id="riga_ticket_' + idx + '" class="riga_ticket ombra_elementi_ticket" data-stato="CHIUSO" data-chiusura="' + ($riga.attr("data-chiusura") || "") + '" data-mail-reminder="' + ($riga.attr("data-mail-reminder") || "") + '" onclick="cliccato_ticket(\'' + idx + '\')" onmouseover="sopra_riga_ticket(\'' + idx + '\')" onmouseout="fuori_riga_ticket(\'' + idx + '\')">'
				+ $riga.html()
				+ '</div>';
			$riga.stop(true, true).remove();
			$("#lista_ticket_archiviati").append(template_archived_tickets);
			colora_ticket_archiviati();
			attiva_nicescroll_archiviati();

			// torno a container_ticket
			$("#filter_tickets").css("z-index", 150);
			$("#btn_archive_tickets").show();
			$("#add_ticket").show();
			$("#linguetta_menu_dx").show();
			aperto_det_ticket = 0;
			aperto_container_chat = 0;
			answer_opened = 0;
			aggiorna_btn_send_message();
			ticket_corrente = null;
			update_counter_tickets();
			attiva_nicescroll_ticket();
		},
		error: function(xhr, status, error) {
			console.error('Errore ajax archivia_ticket:', status, error, xhr.responseText);
		}
	});
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// mostra RIPRISTINA TICKET in basso a sinistra (stessa posizione di btn_archive_ticket nei ticket attivi) se il
// ticket aperto e' archiviato (stato CHIUSO); altrimenti lo nasconde. restore_ticket_archived e' figlio di
// #archived_ticket_list (nascosta quando il ticket e' aperto): lo sposto nel body per renderlo visibile
function show_btn_restore() {
	var $restore = $("#restore_ticket_archived");
	if ($restore.length === 0 || ticket_corrente === null) return;
	var archiviato = false;
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(ticket_corrente)) {
			archiviato = (String(Ticket[i][5]).toUpperCase() === "CHIUSO");
			break;
		}
	}
	if (!archiviato) {
		$restore.stop(true, true).hide();
		return;
	}
	// compare con uno scrollLeft come btn_archive_ticket: parte fuori schermo a sinistra e scorre fino alla posizione finale
	$restore.appendTo("body").stop(true, true).css({"display": "flex", "z-index": 1000000});
	var left_fuori = -$restore.outerWidth();
	btn_restore_in_animazione = true;
	posiziona_btn_restore(left_fuori);
	$({ left: left_fuori }).stop(true, true).animate({ left: LEFT_BTN_RESTORE }, {
		duration: tempo_transizioni * 3,
		queue: false,
		step: function(now) { posiziona_btn_restore(now); },
		complete: function() { btn_restore_in_animazione = false; posiziona_btn_restore(); }
	});
}
var btn_restore_in_animazione = false;
// posizione finale fissa di restore_ticket_archived (left a sinistra di container_chat, senza sovrapporsi)
var LEFT_BTN_RESTORE = 120.994;
// stessa posizione di btn_archive_ticket (vedi posiziona_ticket_aperto_btn)
function posiziona_btn_restore(left) {
	var $restore = $("#restore_ticket_archived");
	if ($restore.css("display") === "none") return;
	// durante lo scroll di comparsa il left e' gestito da show_btn_restore: ignoro le chiamate esterne (senza left)
	if (btn_restore_in_animazione && left === undefined) return;
	// top dinamico: stesso criterio di calcola_pos_btn_archive(), il margine dal fondo (bottom_bar_menu + 77) si
	// legge una sola volta partendo dal top di riferimento 607 e poi resta costante al variare dell'altezza finestra
	var fondo = window.innerHeight - 7 - parseInt($("#bottom_bar_menu").css("height")) - 77;
	if (margine_fondo_btn_restore === null) {
		margine_fondo_btn_restore = fondo - (607 + $restore.outerHeight());
	}
	$restore.css({
		"left": (left === undefined ? LEFT_BTN_RESTORE : left),
		"top": fondo - margine_fondo_btn_restore - $restore.outerHeight()
	});
}
var margine_fondo_btn_restore = null;
// rimette restore_ticket_archived al suo posto originale, nascosto e senza posizione inline
function reset_btn_restore() {
	btn_restore_in_animazione = false;
	$("#restore_ticket_archived").stop(true, true).hide().css({"left": "", "top": ""}).appendTo("#archived_ticket_list");
}
//////////////////////////////////////////////////////////////////////////////////
function restore_ticket() {
	if (aperto_det_ticket != 1 || ticket_corrente === null) return;
	var idx = ticket_corrente;
	var $riga = $("#riga_ticket_" + idx);
	if ($riga.length === 0) return;

	var indice = -1;
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(idx)) { indice = i; break; }
	}
	if (indice === -1) return;
	// solo un ticket archiviato (stato CHIUSO) aperto dalla vista ARCHIVIATI puo' essere ripristinato
	if (String(Ticket[indice][5]).toUpperCase() !== "CHIUSO") return;

	$.ajax({
		url: 'archive_tickets.php',
		type: 'POST',
		contentType: 'application/json; charset=utf-8',
		data: JSON.stringify({ ID: idx, stato: "APERTO" }),
		dataType: 'json',
		success: function(response) {
			if (!(response && response.success)) {
				console.error('Errore ripristino ticket:', response && response.error);
				return;
			}
			Ticket[indice][5] = "APERTO";
			Ticket[indice][11] = 0;

			// stato: da CHIUSO ad APERTO
			$riga.attr("data-stato", "APERTO").attr("data-chiusura", 0);
			$riga.find("#riga_ticket_stato_" + idx).text("APERTO");

			// colori del blocco data: tolgo gli stili inline messi da colora_ticket_archiviati()
			// e ricalcolo i giorni e l'eventuale allarme come in populate_ticket_page
			var $data = $riga.find("#riga_ticket_date_" + idx);
			$data.css("background-color", "").css("animation", "");
			$data.find(".cont_data_day, .cont_data_month, .cont_data_year, .cont_data_diff").css("color", "");
			var data_obj = Ticket[indice][3] ? new Date(Ticket[indice][3]) : null;
			var diff_giorni = 0;
			if (data_obj && !isNaN(data_obj.getTime())) {
				var oggi = new Date();
				oggi.setHours(0,0,0,0);
				data_obj.setHours(0,0,0,0);
				diff_giorni = Math.abs((data_obj - oggi) / 86400000);
			}
			$data.find(".cont_data_diff").text(parseInt(diff_giorni) + " GIORN" + (parseInt(diff_giorni) === 1 ? "O" : "I"));
			var allarme = (diff_giorni >= trigger_alarm_ticket);
			$data.toggleClass("cont_data_ticket_alert", allarme);
			$data.find(".cont_data_day, .cont_data_month, .cont_data_year, .cont_data_diff").toggleClass("class_style_date", allarme);
			$data.find(".cont_data_diff").toggleClass("cont_data_diff_pulse", allarme);

			// chiudo modal e chat
			$(window).off("resize");
			$("#modal_dropdown_ticket_new").css("z-index", "115").fadeOut(tempo_transizioni);
			$("#container_chat").stop(true, true).hide();
			$("#close_open_ticket").stop(true, true).hide();
			$("#chat_answers_scroll").getNiceScroll().remove();
			$("#chat_answers_scroll").empty();

			// nuovo template senza gli stili inline di posizione (la riga era stata spostata nel body),
			// reinserito in #lista_ticket (container_ticket) prima del modal
			var template_ticket_ripristinato = '<div id="riga_ticket_' + idx + '" class="riga_ticket ombra_elementi_ticket" data-stato="APERTO" data-chiusura="0" data-mail-reminder="' + ($riga.attr("data-mail-reminder") || "") + '" onclick="cliccato_ticket(\'' + idx + '\')" onmouseover="sopra_riga_ticket(\'' + idx + '\')" onmouseout="fuori_riga_ticket(\'' + idx + '\')">'
				+ $riga.html()
				+ '</div>';
			$riga.stop(true, true).remove();
			$("#modal_dropdown_ticket_new_base").before(template_ticket_ripristinato);

			// riporto in vista container_ticket: lista normale visibile, archiviati nascosti
			$("#lista_ticket > .riga_ticket").show();
			$("#lista_ticket").show();
			$("#lista_ticket_archiviati").getNiceScroll().remove();
			$("#archived_ticket_list").hide();
			$("#close_tickets_archived").hide();
			$("#title_archived").hide();
			$("#delete_archived_ticket").stop(true, true).hide().css({"left": "", "top": ""}).appendTo("#archived_ticket_list");
			reset_btn_restore();
			archived_ticket_opened = 0;
			ticket_aperto_da_archiviati = false;
			$("#filter_tickets").css("z-index", 150).show();
			$("#btn_archive_tickets").show();
			$("#add_ticket").show();
			$("#linguetta_menu_dx").show();
			$("#procione").show();

			aperto_det_ticket = 0;
			aperto_container_chat = 0;
			answer_opened = 0;
			ticket_corrente = null;
			aggiorna_btn_send_message();
			update_counter_tickets();
			attiva_nicescroll_ticket();
		},
		error: function(xhr, status, error) {
			console.error('Errore ajax ripristino ticket:', status, error, xhr.responseText);
			alert('Errore di comunicazione con il server.');
		}
	});
}
// applica lo stile (sfondo nero, testo grigio) al blocco data SOLO dei ticket presenti in #lista_ticket_archiviati:
// va richiamata ogni volta che una riga viene inserita/ricostruita dentro quel container, mai sulla lista_ticket normale
function colora_ticket_archiviati() {
	$("#lista_ticket_archiviati .riga_ticket .cont_data_ticket").css("background-color", "rgb(0 0 0)");
	$("#lista_ticket_archiviati .riga_ticket .cont_data_day").css("color", "#c5c5c5");
	$("#lista_ticket_archiviati .riga_ticket .cont_data_month").css("color", "#c5c5c5");
	$("#lista_ticket_archiviati .riga_ticket .cont_data_year").css("color", "#c5c5c5");
	$("#lista_ticket_archiviati .riga_ticket .cont_data_diff").css("color", "#c5c5c5").removeClass("cont_data_diff_pulse");
	$("#lista_ticket_archiviati .riga_ticket .cont_data_ticket_alert").css("color", "#c5c5c5").css("background-color", "rgb(0 0 0)").css("animation", "none");
}

//////////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per aprire e chiudere il container dei ticket archiviati
function mostra_ticket_archived() {
	archived_ticket_opened = 1;  
	$("#lista_ticket").fadeOut();
	$("#archived_ticket_list").fadeIn();
	attiva_nicescroll_archiviati();
	$("#title_archived").fadeIn();
	$("#filter_tickets").fadeOut(); 
	$("#close_tickets_archived").stop(true, true).fadeIn(tempo_transizioni);
	$("#add_ticket").fadeOut();
	$("delete_archived_ticket").fadeIn();
	$("#btn_archive_tickets").fadeOut();
	
	reset_filtri_ticket();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////
function delete_archived_ticket() {
	// il ticket deve essere quello aperto da cliccato_ticket() e deve provenire dalla vista ARCHIVIATI
	if (!ticket_aperto_da_archiviati || aperto_det_ticket != 1 || ticket_corrente === null) return;
	var id_ticket_archived = ticket_corrente;

	var indice = -1;
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(id_ticket_archived)) { indice = i; break; }
	}
	if (indice === -1) return;

	$.ajax({
		url: 'cancel_ticket_archived.php',
		type: 'POST',
		contentType: 'application/json; charset=utf-8',
		data: JSON.stringify({ ID: id_ticket_archived }),
		dataType: 'json',
		success: function(res){
			if (!(res && res.success)) {
				console.error('Errore cancellazione ticket archiviato:', res && res.error);
				return;
			}
			// rimuove il ticket cancellato dall'array in memoria e dal DOM
			Ticket.splice(indice, 1);
			$("#riga_ticket_" + id_ticket_archived).stop(true, true).remove();

			$(window).off("resize");
			$("#modal_dropdown_ticket_new").css("z-index", "115").fadeOut(tempo_transizioni);
			$("#container_chat").stop(true, true).hide();
			$("#close_open_ticket").stop(true, true).hide();
			$("#chat_answers_scroll").getNiceScroll().remove();
			$("#chat_answers_scroll").empty();
			$("#filter_tickets").css("z-index", 150);

			// il ticket era aperto dalla vista ARCHIVIATI: #lista_ticket era stata mostrata solo per rendere
			// visibili container_chat/modal (suoi figli), con le righe normali nascoste (vedi cliccato_ticket());
			// la rinascondo e rimostro la lista archiviati, come fa close_ticket() nello stesso caso
			$("#lista_ticket > .riga_ticket").show();
			$("#lista_ticket").hide();
			$("#archived_ticket_list").show();
			$("#close_tickets_archived").show();
			$("#title_archived").show();
			// rimetto delete_archived_ticket al suo posto originale (figlio di #archived_ticket_list), nascosto
			// e senza la posizione inline applicata da posiziona_delete_archived_ticket()
			$("#delete_archived_ticket").stop(true, true).hide().css({"left": "", "top": ""}).appendTo("#archived_ticket_list");
			reset_btn_restore();

			aperto_det_ticket = 0;
			aperto_container_chat = 0;
			answer_opened = 0;
			ticket_aperto_da_archiviati = false;
			ticket_corrente = null;
			aggiorna_btn_send_message();
			update_counter_tickets();
			attiva_nicescroll_archiviati();
			attiva_nicescroll_ticket();
		},
		error: function(xhr, status, error) {
			console.error('Errore ajax cancel_ticket_archived:', status, error, xhr.responseText);
			alert('Errore di comunicazione con il server.');
		}
	});
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per azzerare tutti i filtri attivi (gravita' e destinatari) sulla lista ticket
function reset_filtri_ticket() {
	// filtro gravita'
	gravita_attiva = null;
	$(".gravity_square").removeClass("gravity_square_selected");
	$(".gravity_square").css("opacity", 1).css("background-color", "");
	$.each(gravity_icon_colors, function(id, color) {
		$("#" + id + " svg.icon_gravity_svg").css("fill", color);
	});
	$("#container_ticket").css("background-color", "rgb(127, 104, 78)");
	ticket_filtrati = Ticket;
	populate_ticket_page();

	// filtro destinatari
	$("#dropdown_recipients .recipients_ticket").removeClass("selected");
	$("#lista_ticket .riga_ticket").show();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function close_ticket_archived() {
	archived_ticket_opened = 0;
	$("#close_tickets_archived").stop(true, true).hide();
	$("#title_archived").fadeOut();
	$("#lista_ticket_archiviati").getNiceScroll().remove();
	$("#archived_ticket_list").fadeOut();
	$("#filter_tickets").fadeIn();
	$("#lista_ticket").fadeIn();
    $("#title_archived").fadeOut();
	$("delete_archived_ticket").fadeOut();
    $("#add_ticket").fadeIn(); 
	$("#btn_archive_tickets").fadeIn();
	attiva_nicescroll_ticket();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per 
function show_btn_save_ticket() {
	ticket_new = 1;
 
  function campo_selezionato(selector, placeholder) {
		var v = String(getVal(selector)).trim();
		return (v && v !== placeholder) ? v : "";
	}

	var nome_ticket         = campo_selezionato("#riga_nome_new", "INSERISCI TITOLO");
	//la descrizione contiene uno <span>, quindi si legge con text() e non con getVal
	var descrizione_ticket  = $("#ticket_messaggio_new").text().trim();
	if (descrizione_ticket === "Inserisci descrizione") descrizione_ticket = "";
	var destinatario_ticket = String($("#riga_infobar_new").attr("data-recipient") || "").trim();
	var settore_ticket      = campo_selezionato("#riga_tipo_argomento_new", "SETTORE");
	var gravita_ticket      = campo_selezionato("#ticket_warning_new", "");

	var campi = (nome_ticket !== '' && descrizione_ticket !== '' && destinatario_ticket !== '' && settore_ticket !== '' && gravita_ticket !== '');

	if (campi) {
		var $btn = $('#pulsante_salva_ticket');
		// se e' gia' visibile non rifaccio l'animazione ad ogni tasto premuto
		if (!$btn.is(':visible')) {
			var top_finale = $btn.data("top_finale");
			if (top_finale === undefined) {
				top_finale = parseFloat($btn.css("top"));
				$btn.data("top_finale", top_finale);
			}
			$btn.stop(true, true).css({ display: "block", top: (top_finale + 80) + "px", opacity: 0 }).animate({ top: top_finale, opacity: 1 }, { duration: tempo_transizioni*2, queue: false });
		}
	} else {
		var $btn_nascosto = $('#pulsante_salva_ticket');
		$btn_nascosto.stop(true, true).hide();
		// ripristino la posizione finale, cosi' la prossima animazione parte sempre da li'
		if ($btn_nascosto.data("top_finale") !== undefined) $btn_nascosto.css("top", $btn_nascosto.data("top_finale") + "px");
	}
}
	//////////////////////////////////////////////////////////////////////////////////////////////////////////		//////////////////////////////////////////////////////////////////////////////////////////////////////////
//funzioni per aprire un nuovo ticket e modificarne i campi
function aggiungi_ticket() {
	ticket_new = 1;
    
	$("#lista_ticket").getNiceScroll().remove();
	$("#linguetta_menu_dx ").hide();//97
	$("#procione").hide();		
	$("#modal_dropdown_ticket_new").fadeIn(tempo_transizioni);
	$("#btn_archive_tickets").fadeOut(tempo_transizioni);
	//il pulsante salva ticket compare (con animazione) solo quando i campi sono completi: vedi show_btn_save_ticket
	$("#pulsante_salva_ticket").stop(true, true).hide();
	$("#filter_tickets").fadeOut(tempo_transizioni);
	$("#add_ticket").fadeOut(tempo_transizioni);

	var container_top_finale = 179;
	var chiudi_top_finale = 309;
	var offset_scroll_top = 40;

	$("#container_riga_ticket_new").stop(true, true).css({
		height: 157,
		top: (container_top_finale - offset_scroll_top) + "px",
		display: "block"
	}).animate({ top: container_top_finale }, { duration: tempo_transizioni*2, queue: false });

	$("#chiudi_new_ticket").stop(true, true).css({
		top: (chiudi_top_finale - offset_scroll_top) + "px",
		display: "block"
	}).animate({ top: chiudi_top_finale }, { duration: tempo_transizioni*2, queue: false });

	var mesi = ["GEN","FEB","MAR","APR","MAG","GIU","LUG","AGO","SET","OTT","NOV","DIC"];
	var oggi = new Date(oraserver * 1000);
	$("#riga_ticket_date_new .cont_data_day").text(oggi.getDate());
	$("#riga_ticket_date_new .cont_data_month").text(mesi[oggi.getMonth()]);
	$("#riga_ticket_date_new .cont_data_year").text(oggi.getFullYear());
	$("#riga_ticket_date_new .cont_data_diff").text("0 GIORNI");

	if (ticket_new == 1) {
		$("#riga_nome_new").attr('contenteditable', 'true');
		$("#ticket_messaggio_new").attr('contenteditable', 'true');
		$("#riga_tipo_argomento_new").attr('contenteditable', 'false');
		$("#ticket_warning_new").attr('contenteditable', 'false');
	}
	show_btn_save_ticket();
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//funzioni per filtri: apre lista destinatari ticket e li seleziona
function open_list_recipients() {
	if (aperta_dropdown_destinatari_ticket) {
		close_list_recipients();
		return;
	}
	$("#recipients_list_dropdown").css('display','block').hide().slideDown(177);
	aperta_dropdown_destinatari_ticket = 1;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
function close_list_recipients() {
	$("#recipients_list_dropdown").slideUp(177);
	aperta_dropdown_destinatari_ticket = 0;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
// chiudi dropdown destinatari ticket cliccando fuori o sopra riga_infobar_new senza aver selezionato nulla
// (un click sulla riga stessa passa invece da open_list_recipients, che fa da toggle)
$(document).on('mousedown', function(e){
	if (aperta_dropdown_destinatari_ticket) {
		var $riga = $('#riga_infobar_new');
		if (!$riga.is(e.target) && $riga.has(e.target).length === 0) {
			close_list_recipients();
		}
	}
});
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
// chiudi dropdown destinatari cliccando fuori
$(document).on('mousedown', function(e){
	if(aperta_dropdown_recipients){
		var container = $('#dropdown_recipients');
		var selectField = $('#select_recipient');
		if(!container.is(e.target) && container.has(e.target).length===0
		   && !selectField.is(e.target) && selectField.has(e.target).length===0){
			chiudi_lista_destinatari();
		}
	}
});
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
///scorrimento icone gravity (posizione "left" a riposo, in px)
var OFFSET_SCORRI_GRAVITY = 440;
var ICONE_GRAVITY_LEFT = {
	"#ticket_info": 731,
	"#ticket_alarm": 931,
	"#ticket_disaster": 831,
	"#ticket_emergency": 1031
};
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
///funzione per aprire il div selector gravity
	var aperto_sel_grav=0;
function open_selector_gravity(e) {
	
	if (aperto_sel_grav==1) {
		chiudi_selector_gravity();
		return;
	}else{}
	
	$("#selector_gravity").animate({ width: "667px" }, 300);
	aperto_sel_grav=1;
	
	
	
	
	
	
//	if (ticket_new != 1) return;
//	e.stopPropagation();
//
//	var $dd = $("#selector_gravity");
//	if ($dd.length === 0) return;
//
//	if ($dd.is(":visible")) {
//		chiudi_selector_gravity();
//		return;
//	}
//
//	$dd.stop(true).css({ display: "block", left: "307px" });
//
//	$.each(ICONE_GRAVITY_LEFT, function(selettore, left) {
//		//$(selettore).stop(true).css("left", (left + OFFSET_SCORRI_GRAVITY) + "px").animate({ left: left + "px" }, 300);
//	});
//
//	$(document).off("click.selector_gravity").on("click.selector_gravity", function(ee) {
//		if (!$(ee.target).closest("#ticket_warning_new, #selector_gravity").length) {
//			chiudi_selector_gravity();
//		}
//	});
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//funzione per chiudere il div selector gravity
function chiudi_selector_gravity() {
	$("#selector_gravity").animate({ width: "0px" }, 300)
	aperto_sel_grav=0;
//	$.each(ICONE_GRAVITY_LEFT, function(selettore, left) {
//		$(selettore).stop(true).animate({ left: (left + OFFSET_SCORRI_GRAVITY) + "px" }, 300);
//	});
//
//	$("#selector_gravity").stop(true).animate({ left: "816px" }, 300, function() {
//		$(this).hide();
//	});
//	$(document).off("click.selector_gravity");
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
////funzione per selezionare la gravita e salvarla nel db
function select_gravity(tipo_gravita) {
	if (ticket_new != 1) return;

	tipo_gravita = (tipo_gravita || "").replace("#", "");

	var livello_gravita;
	if (tipo_gravita == "ticket_info") livello_gravita = 1;
	else if (tipo_gravita == "ticket_disaster") livello_gravita = 2;
	else if (tipo_gravita == "ticket_alarm") livello_gravita = 3;
	else if (tipo_gravita == "ticket_emergency") livello_gravita = 4;
	else return;

	// stesso criterio di populate_ticket_page per colorare il blocco gravita'
	var classe_gravita = "cont_warning_ticket_info";
	if (livello_gravita >= 3) classe_gravita = "cont_warning_ticket_alarm";
	else if (livello_gravita === 2) classe_gravita = "cont_warning_ticket_warning";

	// riusa l'icona gia' presente nel div cliccato dentro selector_gravity
	// (i div sorgente centrano l'icona con "text-align:center" + "padding-top",
	// impostazioni che non seguono l'svg quando viene clonato altrove: l'icona va
	// quindi normalizzata con dimensioni fisse e centrata via flexbox, indipendentemente
	// dal viewBox/aspect-ratio proprio di ciascuna icona)
	var $icona = $("#" + tipo_gravita + " svg").first().clone()
		.removeAttr("style")
		.attr({ width: 48, height: 48 })
		.css({ display: "block", margin: "auto" });

	// il testo con il livello resta nel DOM (font-size:0) perche' getVal()/generate_state()
	// leggono il valore della gravita' dal nodo di testo di #ticket_warning_new
	$("#ticket_warning_new")
		.removeClass("cont_warning_ticket_info cont_warning_ticket_warning cont_warning_ticket_alert cont_warning_ticket_alarm")
		.addClass(classe_gravita)
		.empty()
		.append($icona)
		.append(document.createTextNode(String(livello_gravita)))
		.css({ "font-size": "0", display: "flex", "align-items": "center", "justify-content": "center" });

	chiudi_selector_gravity();
	generate_state();
	show_btn_save_ticket();
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
////funzione per selezionare uno o piu' destinatari
/*function seleziona_destinatario(e, recipient) {
	e.stopPropagation();
	var $target = $(e.target);

	// in chat e' selezionabile un solo destinatario per risposta (a differenza del filtro ticket)
	// "recipient_message" (dropdown mittente) o "recipient_message_chat" (dropdown destinatario, classe propria
	// per lo stile diverso): stessa logica di selezione per entrambe, solo lo stile cambia
	if ($target.hasClass("recipient_message") || $target.hasClass("recipient_message_chat")) {
		var era_selezionato = $target.hasClass("selected");
		$target.siblings(".recipient_message, .recipient_message_chat").removeClass("selected");
		$target.toggleClass("selected", !era_selezionato);
		var nome_scelto = era_selezionato ? "" : recipient;

		// dropdown dentro #select_recipient_message (apri_lista_destinatari_chat(..., 'dest')): e' la sola
		// dove si scelga il vero destinatario della mail. Il nome va in data-destinatario (letto da
		// send_notification_message al salvataggio) e non deve toccare il mittente/name_sender_text, quindi
		// niente chiamata ad aggiorna_btn_send_message (quella dipende solo da mittente + testo risposta)
		var $pulsante_dest = $target.closest(".chat_answer_recipient");
		if ($pulsante_dest.length) {
			var idx_dest = $pulsante_dest.attr("id").replace("select_recipient_message_", "");
			$pulsante_dest.attr("data-destinatario", nome_scelto);
			$("#select_recipient_text_" + idx_dest).text(nome_scelto || placeholder_destinatario).css("color", nome_scelto ? "" : "#d9d9d9");
			chiudi_lista_destinatari_chat();
			return;
		}

		// dropdown dentro #name_sender_<idx> (apri_lista_destinatari_chat(..., 'mittente')): sceglie solo chi
		// scrive la risposta (testo mostrato nel badge), senza alcun legame con l'invio della notifica mail
		var idx = $target.closest(".chat_answer_sender").attr("id").replace("name_sender_", "");
		$("#name_sender_text_" + idx).text(nome_scelto || placeholder_mittente).css("color", nome_scelto ? "" : "#d9d9d9");

		chiudi_lista_destinatari_chat();
		aggiorna_btn_send_message();
		return;
	}

	$target.toggleClass("selected");

	var destinatari_ticket = $("#recipients_list .recipients.selected").map(function(){
		return $(this).text();
	}).get().join(",");

	var $label = $("#riga_infobar_new");
	$label.contents().filter(function(){ return this.nodeType === 3; }).first().replaceWith(destinatari_ticket);
	$label.attr("data-recipient", destinatari_ticket);
	chiudi_lista_destinatari()
	generate_state();
	show_btn_save_ticket();
} */
//////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////
//funzioni per filtri: apre lista destinatari e li seleziona
function apri_lista_destinatari() {
	if (aperta_dropdown_recipients) {
		chiudi_lista_destinatari();
		return;
	}
	$("#dropdown_recipients").css('display','block').hide().slideDown(177);
	aperta_dropdown_recipients = 1;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
function chiudi_lista_destinatari() {
	$("#dropdown_recipients").slideUp(177);
	aperta_dropdown_recipients = 0;

	var destinatari_selezionati = $("#dropdown_recipients .recipients_ticket.selected").map(function(){
		return $(this).text().trim();
	}).get();

	var testo_label = destinatari_selezionati.length > 0 ? destinatari_selezionati.join(", ") : "SELEZIONA";

	$("#select_recipient").contents().filter(function(){ return this.nodeType === 3; }).first().replaceWith(testo_label);
}
/////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
////funzione per selezionare uno o piu' destinatari
function seleziona_destinatario_chat(e, recipient) {
	e.stopPropagation();
	var $target = $(e.target);

	if ($target.hasClass("recipient_message") || $target.hasClass("recipient_message_chat")) {

		// dropdown dentro #select_recipient_message (apri_lista_destinatari_chat(..., 'dest')): e' la sola
		// dove si scelgano i veri destinatari della mail, ora multi-selezionabili (a differenza del mittente,
		// sotto, e del filtro ticket, che restano a scelta singola/altra logica). I nomi scelti vanno in
		// data-destinatario separati da "," (stesso formato di destinatari_ticket/send_notification_ticket),
		// letti da send_notification_message al salvataggio: non deve toccare il mittente/name_sender_text,
		// quindi niente chiamata ad aggiorna_btn_send_message (quella dipende solo da mittente + testo risposta)
		var $pulsante_dest = $target.closest(".chat_answer_recipient");
		if ($pulsante_dest.length) {
			$target.toggleClass("selected");
			var nomi_scelti = $target.closest(".recipients_dropdown_message").find(".recipient_message_chat.selected").map(function(){
				return $(this).text().trim();
			}).get();

			var idx_dest = $pulsante_dest.attr("id").replace("select_recipient_message_", "");
			var testo_scelto = nomi_scelti.join(", ");
			$pulsante_dest.attr("data-destinatario", nomi_scelti.join(","));
			$("#select_recipient_text_" + idx_dest).text(testo_scelto || placeholder_destinatario).css("color", testo_scelto ? "" : "#d9d9d9");
			attiva_nicescroll_destinatari_chat();
			return;
		}

		// dropdown dentro #name_sender_<idx> (apri_lista_destinatari_chat(..., 'mittente')): sceglie solo chi
		// scrive la risposta (testo mostrato nel badge), a scelta singola, senza alcun legame con l'invio della notifica mail
		var era_selezionato = $target.hasClass("selected");
		$target.siblings(".recipient_message, .recipient_message_chat").removeClass("selected");
		$target.toggleClass("selected", !era_selezionato);
		var nome_scelto = era_selezionato ? "" : recipient;

		var idx = $target.closest(".chat_answer_sender").attr("id").replace("name_sender_", "");
		$("#name_sender_text_" + idx).text(nome_scelto || placeholder_mittente).css("color", nome_scelto ? "" : "#d9d9d9");

		chiudi_lista_destinatari_chat();
		aggiorna_btn_send_message();
		return;
	}

	$target.toggleClass("selected");

	var nomi_destinatari_ticket = $("#recipients_list_dropdown .recipients.selected").map(function(){
		return $(this).text().trim();
	}).get();

	// pillole dei destinatari scelti: centrate a sinistra, una di fianco all'altra, dentro riga_infobar_new
	// (stessa classe tag_nome_tecnico usata per i destinatari nei ticket gia' salvati, vedi generate_state)
	var $pillole = $("#recipients_list").empty();
	nomi_destinatari_ticket.forEach(function(nome){
		$('<span class="tag_nome_tecnico"></span>').text(nome).appendTo($pillole);
	});
	$("#recipients_placeholder_new").toggle(nomi_destinatari_ticket.length === 0);

	$("#riga_infobar_new").attr("data-recipient", nomi_destinatari_ticket.join(","));
	generate_state();
	show_btn_save_ticket();
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//funzione per filtrare i destinatari selezionati
function filtra_destinatario (event, tag_nome_tecnico) {
	event.stopPropagation();
	$(event.target).toggleClass("selected");

	var destinatari_filtro = $("#dropdown_recipients .recipients_ticket.selected").map(function(){
		return $(this).text().trim().toUpperCase();
	}).get();

	if (destinatari_filtro.length === 0) {
		$("#lista_ticket .riga_ticket").show();
		return;
	}

	$("#lista_ticket .riga_ticket").each(function(){
		var $riga = $(this);
		var nomi_tecnici_ticket = $riga.find(".tag_nome_tecnico").map(function(){
			return $(this).text().trim().toUpperCase();
		}).get();

		var assegnato = false;
		for (var t = 0; t < tecnici.length; t++) {
			var nome_tecnico = String(tecnici[t][0]).toUpperCase();
			if (destinatari_filtro.indexOf(nome_tecnico) !== -1 && nomi_tecnici_ticket.indexOf(nome_tecnico) !== -1) {
				assegnato = true;
				break;
			}
		}

		$riga.toggle(assegnato);
	});
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
///funzione per filtrare la gravita del ticket
function filter_gravity(tipo_gravita){
	tipo_gravita = (tipo_gravita || "").replace("#", "");

	if (gravita_attiva === tipo_gravita) {
		// icona gia' attiva ricliccata: rimuove il filtro
		gravita_attiva = null;
		$(".gravity_square").removeClass("gravity_square_selected");
		$(".gravity_square").css("opacity", 1).css("background-color", "");
		$.each(gravity_icon_colors, function(id, color) {
			$("#" + id + " svg.icon_gravity_svg").css("fill", color);
		});
		$("#container_ticket").css("background-color", "rgb(127, 104, 78)");
		ticket_filtrati = Ticket;
		populate_ticket_page();
		return;
	}

	var livello_gravita;
	if (tipo_gravita == "info_icon") livello_gravita = "1";
	else if (tipo_gravita == "alert_icon") livello_gravita = "2";
	else if (tipo_gravita == "fire_icon") livello_gravita = "3";
	else if (tipo_gravita == "special_spanner_icon") livello_gravita = "4";
	else return;

	$(".gravity_square").css("opacity", 1).css("background-color", "");
	$.each(gravity_icon_colors, function(id, color) {
		$("#" + id + " svg.icon_gravity_svg").css("fill", color);
	});

	if (tipo_gravita == "info_icon") {
	    $("#info_icon").css("background-color", "rgb(255, 212, 0)");
		$("#info_icon svg.icon_gravity_svg").css("fill", "#000000");
		$("#alert_icon").css("opacity", 0);
		$("#fire_icon").css("opacity", 0);
		$("#special_spanner_icon").css("opacity", 0);
	} else if (tipo_gravita == "alert_icon") {
		$("#alert_icon").css("background-color", "rgb(255, 140, 0)");
		$("#alert_icon svg.icon_gravity_svg").css("fill", "#000000");
		$("#info_icon").css("opacity", 0);
		$("#fire_icon").css("opacity", 0);
		$("#special_spanner_icon").css("opacity", 0);
	} else if (tipo_gravita == "fire_icon") {
		$("#fire_icon").css("background-color", "rgb(230, 0, 0)");
		$("#fire_icon svg.icon_gravity_svg").css("fill", "#000000");
		$("#alert_icon").css("opacity", 0);
		$("#info_icon").css("opacity", 0);
		$("#special_spanner_icon").css("opacity", 0);
	} else if (tipo_gravita == "special_spanner_icon") {
		$("#special_spanner_icon").css("background-color", "rgb(0, 180, 216)");
		$("#special_spanner_icon svg.icon_gravity_svg").css("fill", "#000000");
		$("#alert_icon").css("opacity", 0);
		$("#info_icon").css("opacity", 0);
		$("#fire_icon").css("opacity", 0);
	}

	gravita_attiva = tipo_gravita;
	$(".gravity_square").removeClass("gravity_square_selected");
	$("#" + tipo_gravita).addClass("gravity_square_selected");
	$("#container_ticket").css("background-color", "rgb(167, 141, 17)");

	ticket_filtrati = [];
	for (var x = 0; x < Ticket.length; x++) {
		if (String(Ticket[x][8]) == livello_gravita) {
			ticket_filtrati.push(Ticket[x]);
		}
	}

	populate_ticket_page();
}
	
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
var texture_chat_attiva = null; // id (texture_1/2/3) attualmente applicato, null se nessuno
// background di container_chat/modal_dropdown_ticket_new prima di qualsiasi texture: letto una sola
// volta (alla prima selezione) cosi' e' sempre disponibile per il ripristino al click successivo
var texture_chat_bg_originale = null;

// cambia il background-color di container_chat e il background-image di modal_dropdown_ticket_new
// in base al quadrato (texture_1/2/3) cliccato; se si riclicca lo stesso quadrato gia' attivo,
// torna al background precedente invece di riapplicarlo. Il colore e l'immagine associati a ciascun
// quadrato sono letti con jQuery dai suoi data-bg-color/data-bg-image (vedi HTML in #texture_buttons)
function change_texture_chat(colore_texture) {

	if (aperto_container_chat != 1) return;

	var id_texture = (colore_texture || "").replace("#", "");
	var $texture_el = $("#" + id_texture);
	var background_color = $texture_el.data("bg-color");
	var background_image = $texture_el.data("bg-image");
	if (!background_color || !background_image) return;

	var $chat = $("#container_chat");
	var $modal = $("#modal_dropdown_ticket_new");

	if (texture_chat_bg_originale === null) {
		texture_chat_bg_originale = {
			background_color: $chat.css("background-color"),
			background_image: $modal.css("background-image")
		};
	}

	if (texture_chat_attiva == id_texture) {
		// riclicco la texture gia' attiva: torno al background di partenza
		$chat.css("background-color", texture_chat_bg_originale.background_color);
		$modal.css("background-image", texture_chat_bg_originale.background_image);
		texture_chat_attiva = null;
	} else {
		$("#modal_dropdown_ticket_new_base").fadeIn(0)
		$("#modal_dropdown_ticket_new").fadeOut(170,function(){
			$chat.css("background-color", background_color);
			$modal.css("background-image", background_image);
			texture_chat_attiva = id_texture;
		})
		
		$("#modal_dropdown_ticket_new").fadeIn(170,function(){$("#modal_dropdown_ticket_new_base").fadeOut(0)})
	}
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
///cerca la mail di un tecnico per nome nell'array tecnici (setup.js)
///non dipende dall'ordine [nome, mail] / [mail, nome] della singola voce
function trova_mail_tecnico(nome){
	var cercato = String(nome || "").trim().toUpperCase();
	if (!cercato || typeof tecnici === "undefined") return "";
	for (var t = 0; t < tecnici.length; t++) {
		var voce = tecnici[t];
		if (!voce || voce.length < 2) continue;
		var a = String(voce[0]).trim(), b = String(voce[1]).trim();
		if (a.toUpperCase() === cercato && b.indexOf("@") !== -1) return b;
		if (b.toUpperCase() === cercato && a.indexOf("@") !== -1) return a;
	}
	console.warn("trova_mail_tecnico: '" + nome + "' non trovato. Array tecnici caricato:", JSON.stringify(tecnici));
	return "";
}
///funzione per mandare la notifica del ticket creato
function send_notification_ticket(destinatari_ticket, titolo_ticket){
        if (typeof csrf_token === 'undefined' || !csrf_token) {
        console.error("send_notification_ticket: token di sicurezza mancante");
        return;
    }

        var nomi_destinatari = (destinatari_ticket || "").split(",").map(function(n){ return n.trim(); }).filter(function(n){ return n; });
        if (nomi_destinatari.length === 0) {
        console.warn("send_notification_ticket: nessun destinatario");
        return;
    }

        var descrizione_ticket = $("#ticket_messaggio_new").text();
        var oggetto_mail = "Nuovo ticket creato: " + (titolo_ticket || "Senza titolo");
        var testo_mail = descrizione_ticket;
    
    // Risolvi prima tutte le email
        var emails_da_inviare = [];
        for (var i = 0; i < nomi_destinatari.length; i++) {
        var nome = nomi_destinatari[i];
        var email_trovata = trova_mail_tecnico(nome);
        if (email_trovata) {
            emails_da_inviare.push({nome: nome, email: email_trovata});
        } else {
            console.warn("send_notification_ticket: nessuna mail per '" + nome + "'");
        }
    }
    
        if (emails_da_inviare.length === 0) {
        console.warn("send_notification_ticket: nessuna email valida");
        return;
    }
    
    // Singola chiamata AJAX con batch
    $.ajax({
        url: 'invia_notifica_ticket.php',
        type: 'POST',
        data: {
            csrf_token: csrf_token,
            destinatari: JSON.stringify(emails_da_inviare),  // [{nome, email}, ...]
            subject: oggetto_mail,
            testo: testo_mail
        },
        success: function(response) {
            try {
                var res = (typeof response === 'string') ? JSON.parse(response) : response;
                if (res && res.status === 'error') {
                    console.error("send_notification_ticket: errore server: " + res.message);
                    return;
                }
                console.log("send_notification_ticket: " + (res && res.inviate != null ? res.inviate : emails_da_inviare.length) + " notifiche inviate");
                if (res && res.errori && res.errori.length) {
                    console.warn("send_notification_ticket: invii falliti: " + res.errori.join("; "));
                }
            } catch(e) {
                console.error("send_notification_ticket: risposta server non valida", e);
            }
            // Qui potresti mostrare un toast all'utente
        },
        error: function(xhr, status, error) {
            console.error("send_notification_ticket: errore ajax", status, error, xhr.responseText);
            // Mostra errore all'utente
        }
    });
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//funzioni per aprire e chiudere lista_destinatari chat
var idx_dropdown_destinatari_chat = null;
// "mittente" (default, dropdown dentro #name_sender_<idx>: scelta solo testuale, nessun invio mail) oppure
// "dest" (dropdown dentro #select_recipient_message: l'unica da cui si sceglie il vero destinatario della
// mail, letto da seleziona_destinatario/send_notification_message)
var tipo_dropdown_destinatari_chat = null;

function id_dropdown_destinatari_chat(idx, tipo) {
	return (tipo === "dest" ? "recipients_dropdown_dest_" : "recipients_dropdown_") + idx;
}

// left per centrare recipients_dropdown_dest_<idx> sopra select_recipient_text_<idx>: usata sia all'apertura
// (apri_lista_destinatari_chat) sia al resize (cambio_dimensione_finestra), cosi' le due restano coerenti.
// outerWidth() funziona anche con la dropdown ancora display:none perche' la sua larghezza e' un valore
// esplicito da CSS (145px), non "auto": il browser lo risolve comunque senza bisogno di un box renderizzato.
function calcola_left_dropdown_dest_chat(idx) {
	var rect_testo = $("#select_recipient_text_" + idx)[0].getBoundingClientRect();
	var larghezza_dropdown = $("#" + id_dropdown_destinatari_chat(idx, "dest")).outerWidth();
	return rect_testo.left + rect_testo.width / 2 - larghezza_dropdown / 2;
}

function apri_lista_destinatari_chat(e, idx, tipo) {
	e.stopPropagation();
	// selezionabile solo sulla risposta in composizione (vedi riga_answer_html: idx = "new")
	if (idx !== "new") return;
	tipo = tipo || "mittente";

	var stessa_riga = aperta_lista_destinatari_chat && idx_dropdown_destinatari_chat === idx && tipo_dropdown_destinatari_chat === tipo;
	if (aperta_lista_destinatari_chat) chiudi_lista_destinatari_chat();
	if (stessa_riga) return;

	// position:fixed (vedi CSS) per non farla tagliare dall'overflow:hidden di #chat_answers_scroll/.list_chat:
	// la posizione va quindi calcolata rispetto al viewport invece di lasciarla ereditare dal genitore.
	// ancorata con "bottom" (non "top"), e slideDown/slideUp (che animano solo l'altezza mantenendo fermo il
	// bordo opposto a quello che cresce) la fanno comparire dal basso verso l'alto in apertura e richiudere
	// dall'alto verso il basso in chiusura
	var rect = e.currentTarget.getBoundingClientRect();
	if (tipo === "dest") {
		// recipients_dropdown_dest_<idx>: left calcolato per restare centrata sopra select_recipient_text_<idx>
		// (il testo del badge, non l'intero pulsante che include anche l'icona), cosi' segue il badge invece di
		// restare fissa su una coordinata statica; bottom agganciato al bordo SUPERIORE di select_recipient_message
		// (rect.top, non rect.bottom) cosi' la dropdown compare sempre sopra l'icona svg del badge, senza sovrapporla
		$("#" + id_dropdown_destinatari_chat(idx, tipo)).css({ left: calcola_left_dropdown_dest_chat(idx), top: "auto", bottom: window.innerHeight - rect.top }).css('display', 'block').hide().slideDown(177);
	} else {
		// recipients_dropdown_<idx> (mittente): ancorata al bordo inferiore di name_sender, cosi' si sovrappone al badge
		$("#" + id_dropdown_destinatari_chat(idx, tipo)).css({ left: rect.left + 15, top: "auto", bottom: window.innerHeight - rect.top }).css('display', 'block').hide().slideDown(177);
	}
	aperta_lista_destinatari_chat = 1;
	idx_dropdown_destinatari_chat = idx;
	tipo_dropdown_destinatari_chat = tipo;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
function chiudi_lista_destinatari_chat() {
	if (idx_dropdown_destinatari_chat === null) return;
	$("#" + id_dropdown_destinatari_chat(idx_dropdown_destinatari_chat, tipo_dropdown_destinatari_chat)).slideUp(177);
	aperta_lista_destinatari_chat = 0;
	idx_dropdown_destinatari_chat = null;
	tipo_dropdown_destinatari_chat = null;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
// chiudi dropdown destinatari chat cliccando fuori, o su un punto della riga che non sia un recipient_message
$(document).on('mousedown', function(e){
	if (!aperta_lista_destinatari_chat) return;
	var dentro_dropdown = $(e.target).closest("#" + id_dropdown_destinatari_chat(idx_dropdown_destinatari_chat, tipo_dropdown_destinatari_chat)).length > 0;
	var sul_pulsante = tipo_dropdown_destinatari_chat === "dest"
		? $(e.target).closest(".chat_answer_recipient").length > 0
		: $(e.target).closest("#name_sender_" + idx_dropdown_destinatari_chat).length > 0;
	if (!dentro_dropdown && !sul_pulsante) {
		chiudi_lista_destinatari_chat();
	}
});
//////////////////////////////////////////////////////////////////////////////
////funzione per aggiornare il contatore dei ticket
var counter_ticket_alarm = 0;
var counter_ticket_opened = 0;
var counter_ticket_archived = 0;
var ticket_max_day = 0;
var ticket_min_day = 0;

function update_counter_tickets() {
	counter_ticket_alarm = 0;
	counter_ticket_opened = 0;
	counter_ticket_archived = 0;
   var count = (typeof Ticket !== 'undefined' && Array.isArray(Ticket)) ? Ticket.length : 0;
   for(x = 0; x<= Ticket.length-1; x++) {
   if(Ticket[x][5] != "CHIUSO" ) {
	   counter_ticket_opened++;
   } else {
	 counter_ticket_archived++;
   }
   var data_ticket = Ticket[x][3];
   var day_ticket = parseInt(Ticket[x][3].split("-")[2]);
   var month_ticket = parseInt(Ticket[x][3].split("-")[1]);
   var year_ticket = parseInt(Ticket[x][3].split("-")[0]);
		if((delta_ora_ticket(day_ticket,month_ticket,year_ticket) >= trigger_alarm_ticket) && (Ticket[x][5] != "CHIUSO" )) {
			//console.log(day_ticket+"-"+month_ticket+"-"+year_ticket)
		counter_ticket_alarm++;
		}
	   		// esewguo inserimento bruteforce su campo 13
			Ticket[x][13]=delta_ora_ticket(day_ticket,month_ticket,year_ticket)


   }
	   $('#num_ticket').text(counter_ticket_opened);
	   // numero di ticket archiviati (stato CHIUSO), sul badge ARCHIVIATI in sidebar (btn_archive_tickets)
	   $('#num_ticket_archiviati').text(counter_ticket_archived);
       if(counter_ticket_alarm) {
	   $('#contatore_ticket').addClass("contatore_ticket_totale_alert cont_data_diff_pulse");
	   } else {
	   $('#contatore_ticket').removeClass("contatore_ticket_totale_alert cont_data_diff_pulse");
	   }
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//verifica i campi obbligatori e genera lo stato: ritorna "APERTO" se validi, altrimenti ""
function generate_state() {
	if (ticket_new != 1) return "";

	var titolo = getVal("#riga_nome_new");
	var messaggio = $("#ticket_messaggio_new").text();
	var settore = getVal("#riga_tipo_argomento_new");
	var gravita = getVal("#ticket_warning_new");
	var destinatari = $("#recipients_list_dropdown .recipients.selected").length;

	var titolo_ok = titolo !== "" && titolo !== "INSERISCI TITOLO";
	var messaggio_ok = messaggio !== "" && messaggio !== "Inserisci descrizione";
	var settore_ok = settore !== "" && settore !== "SETTORE";
	var gravita_ok = gravita !== "";

	if (!titolo_ok || !messaggio_ok || !settore_ok || !gravita_ok || destinatari < 1) {
		return "";
	}

	var stato = "APERTO";
	return stato;
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//aggiorna lo stato in tempo reale mentre si scrivono titolo, descrizione e gravita'
$(document).on("input keyup", "#riga_nome_new, #ticket_messaggio_new, #ticket_warning_new", function() {
	generate_state();
	show_btn_save_ticket();
	if (this.id === "ticket_messaggio_new") nicescroll_ticket_messaggio_singolo($(this));
});
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
function show_anima_ticket(testo, colore){
	$("#savestate_ticket").stop(true, true).css("width",0).css("height",11).css("left",0).css("z-index",9999999);
	if (colore) $("#savestate_ticket").css("background-color", colore);
	$("#savestate_ticket").fadeIn(177)
	$('#savestate_ticket').animate({ width: window.innerWidth}, { queue: true, duration: 177 , complete: function() {if (testo) $('#savestate_ticket_title').text(testo); $('#savestate_ticket_title').fadeIn(177)}})
	$('#savestate_ticket').animate({ height: "177px"}, { queue: true, duration: 177 })
	$('#savestate_ticket').delay(1100).animate({ height: "11px"}, { queue: true, duration: 177 }).animate({ left: window.innerWidth+57}, { queue: true, duration: 177,complete: function(){$("#savestate_ticket").hide()} })
}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//funzione per salvare i ticket nuovi
function save_new_ticket() {
	if (ticket_new != 1) return;

	var stato_ticket = generate_state();
	if (stato_ticket === "") return;

	if (typeof csrf_token === 'undefined' || !csrf_token) {
		alert('Token di sicurezza mancante, ricarica la pagina.');
		return;
	}

	var oggi = new Date();
	var data_ticket = oggi.getFullYear() + "-" + String(oggi.getMonth()+1).padStart(2,"0") + "-" + String(oggi.getDate()).padStart(2,"0");

	var dati = {
		csrf_token: csrf_token,
		titolo_ticket: getVal("#riga_nome_new"),
		descrizione_ticket: $("#ticket_messaggio_new").text(),
		data: data_ticket,
		remind_data: "",
		stato: stato_ticket,
		destinazione:  getVal("#riga_tipo_argomento_new"),
		destinatari: $("#riga_infobar_new").attr("data-recipient") || "",
		gravita: getVal("#ticket_warning_new"),
		risposte: "",
		mail_reminder: "",
		chiusura: ""
	};

	$.ajax({
		url: 'salva_ticket.php',
		type: 'POST',
		contentType: 'application/json; charset=utf-8',
		data: JSON.stringify(dati),
		dataType: 'json',
		success: function(response) {
			if (response && response.success) {
				Ticket.push([
					response.ID,
					dati.titolo_ticket,
					dati.descrizione_ticket,
					dati.data,
					dati.remind_data,
					dati.stato,
					dati.destinazione,
					dati.destinatari,
					dati.gravita,
					dati.risposte,
					dati.mail_reminder,
					dati.chiusura
				]);
				ticket_filtrati = Ticket;
				gravita_attiva = null;
				$(".gravity_square").removeClass("gravity_square_selected");
				$("#container_ticket").css("border", "");
				populate_ticket_page();
				update_counter_tickets();
				console.log(dati);
				console.log(dati.titolo_ticket);
				send_notification_ticket(dati.destinatari, dati.titolo_ticket);
				chiudi_ticket_new();
			} else {
				console.error('Errore salvataggio ticket:', response && response.error);
				
			}
		},
		error: function(xhr, status, error) {
			console.error('Errore ajax salva_ticket:', status, error, xhr.responseText);
		}
	});
	anima_savebar("NUOVO TICKET AGGIUNTO");

}
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
/////funzioni per chiudere un nuovo ticket
function chiudi_ticket_new() {
	ticket_new = 0;
	chiudi_selector_gravity();
    $("#modal_dropdown_ticket_new").fadeOut(tempo_transizioni);
	$("#pulsante_salva_ticket").fadeOut(tempo_transizioni);
	$("#procione").fadeIn(tempo_transizioni);
	$("#btn_archive_tickets").fadeIn(tempo_transizioni);
	$("#add_ticket").fadeIn(tempo_transizioni);
	$("#linguetta_menu_dx ").show();//97
	$("#riga_nome_new").attr('contenteditable', 'false').empty();
	$("#ticket_messaggio_new").attr('contenteditable', 'false').empty();
	chiudi_field_dropdown();
	$("#riga_tipo_argomento_new").attr('contenteditable', 'false').removeAttr('data-field').css("background-color", "").contents().filter(function(){ return this.nodeType === 3; }).first().replaceWith("SETTORE");
	$("#ticket_warning_new").attr('contenteditable', 'false')
		.removeClass("cont_warning_ticket_warning cont_warning_ticket_alert cont_warning_ticket_alarm")
		.addClass("cont_warning_ticket_info")
		.empty()
		.css({ "font-size": "", display: "", "align-items": "", "justify-content": "" })
		.append(document.createTextNode("GRAVITA"))
		.append('<div id="icon_select_gravity" class="placeholder_gravity"></div>');
	$("#recipients_list_dropdown .recipients.selected").removeClass("selected");
	$("#recipients_list").empty();
	$("#recipients_placeholder_new").show();
	$("#recipients_list_dropdown").hide();
	aperta_dropdown_destinatari_ticket = 0;
    $("#filter_tickets").fadeIn(tempo_transizioni);
	$("#riga_infobar_new").removeAttr("data-recipient");
	$("#chiudi_new_ticket").css("display","none");
	$("#container_riga_ticket_new").fadeOut(tempo_transizioni);

	attiva_nicescroll_ticket();
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////funzioni per chiudere un ticket aperto 
function close_ticket() {
	// 1 - verifico quale ticket è aperto (impostato da cliccato_ticket())
	$(window).off("resize");
	if (aperto_det_ticket != 1 || ticket_corrente === null) return;
	var idx = ticket_corrente;
	// catturo il flag in locale: le due animazioni sotto (riga e container_chat) finiscono quasi insieme,
	// cosi' entrambi i complete() vedono lo stesso valore indipendentemente dall'ordine di esecuzione
	var veniva_da_archiviati = ticket_aperto_da_archiviati;
	ticket_aperto_da_archiviati = false;
	// evito doppi click durante l'animazione
	aperto_det_ticket = 0;
	aperto_container_chat = 0;
	answer_opened = 0;
	aggiorna_btn_send_message();
	ticket_corrente = ticket_corrente;
	// se era attiva una texture, il background-color di container_chat e il background-image di
	// modal_dropdown_ticket_new vanno ripristinati a quelli originali prima di chiudere, altrimenti
	// resterebbero quelli della texture anche dopo la chiusura
	if (texture_chat_bg_originale !== null) {
		$("#container_chat").css("background-color", texture_chat_bg_originale.background_color);
	
	}
	// la prossima apertura deve ripartire dal background di default, non da quello lasciato da questo ticket
	texture_chat_attiva = null;
	texture_chat_bg_originale = null;
	// 2 - animazione inversa all'apertura: riga, chat e pulsanti scendono fino al bordo inferiore della finestra
	var fine = window.innerHeight;
	var pos = calcola_pos_ticket_aperto(idx);
	$("#close_open_ticket").stop(true, true).hide();
	// chat_answer, nome e data seguono container_chat tramite posiziona_ticket_aperto_btn (step dell'animazione)
	$("#modal_dropdown_ticket_new").css("z-index", "115").fadeOut(tempo_transizioni);
	// la riga torna esattamente dove si trovava in lista, così il rilascio finale del position:fixed non produce salti
	var orig = ticket_pos_originale || { top: fine, left: pos.left };
	$("#riga_ticket_" + idx).stop(true, true).animate({ top: orig.top, left: orig.left }, { duration: tempo_transizioni, queue: false, complete: function() {
		$(this).removeClass("ticket_trascinabile").css({"position": "", "z-index": "", "top": "", "left": ""});
		// la riga era stata spostata nel body (vedi cliccato_ticket) per restare visibile mentre
		// #archived_ticket_list era nascosta: ora la rimetto al suo posto nella lista archiviati
		if (veniva_da_archiviati) {
			$(this).appendTo("#lista_ticket_archiviati");
		}
	}});
	$("#container_chat").stop(true, true).animate({ top: fine }, { duration: tempo_transizioni, queue: false,
		step: function(now) { posiziona_ticket_aperto_btn(pos, now); },
		complete: function() {
			$(this).hide();
			$("#chat_answers_scroll").getNiceScroll().remove();
			$("#chat_answers_scroll").empty();
			$("#filter_tickets").css("z-index", 150);
			// se il ticket era stato aperto dalla vista ARCHIVIATI, #lista_ticket era stata mostrata solo
			// per rendere visibili container_chat/modal (suoi figli): la rinascondo e rimostro la lista archiviati
			if (veniva_da_archiviati) {
				$("#lista_ticket > .riga_ticket").show();
				$("#lista_ticket").hide();
				$("#archived_ticket_list").show();
				$("#close_tickets_archived").show();
			    $("#title_archived").show();

			} else {
				$("#btn_archive_tickets").show();
				$("#add_ticket").show();
				$("#linguetta_menu_dx").show();
			}
			attiva_nicescroll_ticket();
		}
	});
	$("#btn_archive_ticket").stop(true, true).animate({ top:fine }, {duration: tempo_transizioni});
    $("#procione").show();		
	$("#texture_buttons").stop(true, true).animate({ top:fine }, {duration: tempo_transizioni});
	$("#texture_1").stop(true, true).animate({ top:fine }, {duration: tempo_transizioni});
	$("#texture_2").stop(true, true).animate({ top:fine }, {duration: tempo_transizioni});
	$("#texture_3").stop(true, true).animate({ top:fine }, {duration: tempo_transizioni});
	// RICORDA sparisce scorrendo verso il basso fuori dalla finestra, stessa tecnica (animate top:fine)
	// usata sopra per btn_archive_ticket: icon_remind e title_remind sono position:fixed indipendenti
	// dal genitore .riga_remind, quindi vanno animati anch'essi esplicitamente mantenendo lo stesso
	// offset verticale con cui sono calibrati nel CSS rispetto a riga_remind (+8 e +123)
	$(".riga_remind").stop(true, true).animate({ top: fine }, { duration: tempo_transizioni });
	$("#icon_remind").stop(true, true).animate({ top: fine + 8 }, { duration: tempo_transizioni });
	$("#title_remind").stop(true, true).animate({ top: fine + 123 }, { duration: tempo_transizioni });
	// delete_archived_ticket sparisce scorrendo verso il basso fuori dalla finestra, stessa tecnica
	// (animate top:fine) usata sopra per texture_buttons/btn_archive_ticket; solo al termine lo rimetto
	// al suo posto originale (figlio di #archived_ticket_list), nascosto e senza la posizione inline
	// applicata da posiziona_delete_archived_ticket(), pronto per la prossima apertura dalla vista ARCHIVIATI
	if (veniva_da_archiviati) {
		$("#delete_archived_ticket").stop(true, true).animate({ top: fine }, { duration: tempo_transizioni, complete: function() {
			$(this).hide().css({"left": "", "top": ""}).appendTo("#archived_ticket_list");
		}});
		$("#restore_ticket_archived").stop(true, true).animate({ top: fine }, { duration: tempo_transizioni, complete: reset_btn_restore });
	}
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
// ad ogni carattere digitato si aggiorna solo lo scroll (resize se gia' attivo), senza distruggere/ricreare
// il niceScroll dell'intera lista: farlo su ogni "input" causava un reflow che spostava/nascondeva btn_send_message
$(document).on("input", "#chat_answers_scroll .answer_item", function() {
	var $scroll = $("#chat_answers_scroll");
	if ($scroll.getNiceScroll().length) $scroll.getNiceScroll().resize();
	else if ($scroll[0].scrollHeight > $("#container_chat").innerHeight()) nicescroll_answers();
});
// applica il nicescroll a chat_answers_scroll solo se le risposte superano l'altezza di container_chat
function nicescroll_answers() {
	var $scroll = $("#chat_answers_scroll");
	// il pulsante INVIO segue lo scorrimento delle risposte
	$scroll.off("scroll.sendbtn").on("scroll.sendbtn", function() { if ($("#btn_send_message").is(":visible")) posiziona_btn_send_message(); });
	$scroll.getNiceScroll().remove();
	if ($scroll[0].scrollHeight <= $("#container_chat").innerHeight()) return;
	$scroll.niceScroll({
		cursorcolor: "rgb(255, 0, 0)",
		cursorborder: "0px none #000",
		cursorborderradius: "0px",
		cursoropacitymax: "0.5",
		cursorwidth: "15px",
		autohidemode: true,
		railalign: "right",
		horizrailenabled: false,
		background: "rgba(255,255,255,0.11)",
		zindex: 100000001
	});
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
// html di una riga_answer; salvata = true per le risposte gia' presenti nel database (non editabili)
function riga_answer_html(idx, name_sender, message_text, message_date, salvata, editable, colore_testo, colore_contatore, id, destinatario) {
	// il destinatario e' scelto solo mentre la risposta e' in composizione (editable=true): le risposte
	// gia' salvate hanno il mittente fissato e name_sender non deve essere cliccabile
	var apri_destinatari_attr = editable ? ` onclick="apri_lista_destinatari_chat(event, '`+idx+`', 'mittente')"` : ``;
	// stesso meccanismo di apri_destinatari_attr, ma apre la dropdown "dest" (select_recipient_message):
	// e' la sola che seleziona il vero destinatario della mail (vedi seleziona_destinatario/send_notification_message)
	var apri_destinatari_attr_dest = editable ? ` onclick="apri_lista_destinatari_chat(event, '`+idx+`', 'dest')"` : ``;
	var classe_sender_bloccato = editable ? `` : ` chat_answer_sender_locked`;
	// destinatario: passato solo per le risposte gia' salvate ricostruite da carica_risposte_salvate (vedi
	// relativo commento su ":: destinatario" nella colonna risposte); le righe in composizione partono invece
	// senza destinatario scelto (placeholder), impostato poi da seleziona_destinatario_chat
	var testo_destinatario = destinatario || placeholder_destinatario;
	var colore_destinatario = destinatario ? `` : `color:#d9d9d9;`;
	var attr_data_destinatario = destinatario ? ` data-destinatario="`+destinatario+`"` : ``;
	// "chat_answer_new" va dentro class (non e' un attributo a se') altrimenti $(".chat_answer_new") non
	// trova le risposte gia' salvate: :not(.chat_answer_new) in send_answer()/aggiorna_btn_send_message()
	// finirebbe per includerle di nuovo, facendole risalvare (duplicate) ad ogni nuovo invio
	return `<div class='riga_risposta' id= "`+id+`"><div id="chat_answer_`+idx+`" contenteditable= `+editable+`  class="answer_item`+(salvata ? " chat_answer_new" : "")+`" style= " color :`+colore_testo+`">
				 <div id="name_sender_`+idx+`" class="chat_answer_sender`+classe_sender_bloccato+`" contenteditable="false"`+apri_destinatari_attr+`><svg id="name_sender_svg" fill="#373737" xml:space="preserve" width="100%" height="100%" version="1.0" viewBox="0 0 142.56 12.23" preserveAspectRatio="none" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"><g><polygon points="9.37,0 133.19,0 142.56,9.78 131.25,9.78 127.95,12.23 14.61,12.23 11.31,9.78 0,9.78 "/></g></svg><div id="name_sender_text_`+idx+`" class="chat_answer_sender_text" contenteditable="false">`+name_sender+`</div>
	                 <div id="recipients_dropdown_`+idx+`" class="recipients_dropdown">
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'ANDREA')">ANDREA</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'ANTONIO')">ANTONIO</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'AURORA')">AURORA</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'GIANLUCA')">GIANLUCA</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'GIORGIO')">GIORGIO</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'LARA')">LARA</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'MICHELE')">MICHELE</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'NICOLA')">NICOLA</div>
                 <div class="recipient_message" onclick="seleziona_destinatario_chat(event,'PIETRO')">PIETRO</div>
                 </div></div>
                 <div id="select_recipient_message_`+idx+`" class="chat_answer_recipient" contenteditable="false"`+apri_destinatari_attr_dest+attr_data_destinatario+`><div id="select_recipient_text_`+idx+`" class="chat_answer_recipient_text" style="`+colore_destinatario+`">`+testo_destinatario+`</div><div id="icon_polygon_recipient"><svg id="name_sender_svg" fill="#373737" xml:space="preserve" width="100%" height="100%" version="1.0" viewBox="0 0 142.56 12.23" preserveAspectRatio="none" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"><g><polygon points="9.37,0 133.19,0 142.56,9.78 131.25,9.78 127.95,12.23 14.61,12.23 11.31,9.78 0,9.78 "/></g></svg></div>
	             <div id="recipients_dropdown_dest_`+idx+`" class="recipients_dropdown_message">
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'ANDREA')">ANDREA</div> 
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'ANTONIO')">ANTONIO</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'AURORA')">AURORA</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'GIANLUCA')">GIANLUCA</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'GIORGIO')">GIORGIO</div> 
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'LARA')">LARA</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'MICHELE')">MICHELE</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'NICOLA')">NICOLA</div>
                 <div class="recipient_message_chat" onclick="seleziona_destinatario_chat(event,'PIETRO')">PIETRO</div>
			     </div>
	             </div>
				 <div id="message_date_`+idx+`"  contenteditable= "false" class="chat_answer_date"><svg id="message_date_svg" fill="#000000" xml:space="preserve" width="100%" height="100%" version="1.0" viewBox="0 0 142.56 12.23" preserveAspectRatio="none" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"><g><polygon points="9.37,0 133.19,0 142.56,9.78 131.25,9.78 127.95,12.23 14.61,12.23 11.31,9.78 0,9.78 "/></g></svg>`+message_date+` </div>
				<div id="testo_risposta_`+idx+`" contenteditable="`+editable+`" style="white-space: pre-wrap; max-width: 590px; overflow-wrap: break-word;">`+message_text+`</div><div id="contatore_risposta_`+idx+`" contenteditable="false" class="contatore_risposta _non_selezionabile" style="color: `+colore_contatore+`;">`+message_text.length+`-600</div>
			    </div></div>`
}
////////////////////////////////////////////////////////////////////////////////////////////
// il testo del messaggio e' inserito come testo diretto dentro il chat_answer (niente div/id/class dedicati,
// per lasciare piu' spazio al testo): va quindi letto escludendo mittente (chat_answer_sender), destinatario
// (chat_answer_recipient, che contiene anche la lista AURORA..PIETRO della sua dropdown: .text() la leggerebbe
// comunque anche se nascosta via CSS display:none, visto che non guarda la visibilita'), data (chat_answer_date)
// e il contatore caratteri (contatore_risposta_*, presente solo sulla riga in composizione)
function get_message_text(chat_answer) {
	var $item = $(chat_answer);
	if (!$item.length) return "";
	var $clone = $item.clone();
	$clone.find(".chat_answer_sender, .chat_answer_recipient, .chat_answer_date, [id^='contatore_risposta_']").remove();
	// i <br> inseriti andando a capo (vedi keydown su #chat_answer_new) vanno convertiti in "\n" prima di
	// leggere il testo: .text() li ignora senza lasciare traccia, percio' il testo salvato risultava su
	// un'unica riga alla riapertura del ticket. white-space:pre-wrap su testo_risposta_* fa si' che il "\n"
	// salvato venga ri-visualizzato come riga a capo quando la risposta viene ricreata da carica_risposte_salvate
	$clone.find("br").replaceWith("\n");
	return $clone.text().trim();
}
////////////////////////////////////////////////////////////////////////////////////////////
// badge mittente (#name_sender_new, con la sua icona/dropdown) e badge destinatario (#select_recipient_message_new,
// idem) sono contenteditable="false" dentro l'host contenteditable #chat_answer_new: quell'attributo impedisce
// solo l'editing diretto del loro contenuto, non la loro rimozione come blocco quando una selezione li comprende
// (es. "seleziona tutto" + canc dentro chat_answer_new): il browser li elimina insieme al testo. Si tengono quindi
// in cache i nodi veri (non clonati, cosi' restano gli stessi elementi con gli stessi onclick/listener) e si
// ripristinano se un mutation della risposta in composizione li rimuove.
var chat_answer_new_nodi_protetti = null;
var chat_answer_new_observer = null;

function proteggi_badge_chat_answer_new() {
	var $host = $("#chat_answer_new");
	if (!$host.length) return;
	chat_answer_new_nodi_protetti = {
		mittente: $host.find("#name_sender_new")[0],
		destinatario: $host.find("#select_recipient_message_new")[0]
	};
	if (chat_answer_new_observer) chat_answer_new_observer.disconnect();
	chat_answer_new_observer = new MutationObserver(function() {
		if (!chat_answer_new_nodi_protetti || !$host.closest("body").length) return;
		if (chat_answer_new_nodi_protetti.mittente && !document.getElementById("name_sender_new")) {
			$host.prepend(chat_answer_new_nodi_protetti.mittente);
		}
		if (chat_answer_new_nodi_protetti.destinatario && !document.getElementById("select_recipient_message_new")) {
			var $dopo_mittente = $host.find("#name_sender_new");
			if ($dopo_mittente.length) $(chat_answer_new_nodi_protetti.destinatario).insertAfter($dopo_mittente);
			else $host.prepend(chat_answer_new_nodi_protetti.destinatario);
		}
	});
	chat_answer_new_observer.observe($host[0], { childList: true });
}

// da richiamare non appena #chat_answer_new smette di essere la riga "new" in composizione (invio o annulla),
// altrimenti l'observer restrebbe attivo sul nodo scollegato/rinominato
function rimuovi_protezione_badge_chat_answer_new() {
	if (chat_answer_new_observer) chat_answer_new_observer.disconnect();
	chat_answer_new_observer = null;
	chat_answer_new_nodi_protetti = null;
}

function add_answer() {
	// solo su un ticket esistente e aperto (non in creazione di un nuovo ticket)
	if (aperto_container_chat != 1) return;
	// reset difensivo: idx e' sempre "new" per la riga in composizione, riusato identico da ogni add_answer.
	// Se una dropdown mittente/destinatario era rimasta aperta (es. cancel_answer ha rimosso la riga precedente
	// senza chiuderla prima), questi flag restavano stantii puntando comunque a idx "new": al primo click sulla
	// nuova riga apri_lista_destinatari_chat li leggeva come "stessa dropdown gia' aperta" e la chiudeva invece
	// di aprirla (un click "sprecato", che sembrava non fare nulla)
	aperta_lista_destinatari_chat = 0;
	idx_dropdown_destinatari_chat = null;
	tipo_dropdown_destinatari_chat = null;
	answer_opened = 1;
	var idx = $("#chat_answers_scroll .chat_answer_new").length;
	var oggi = new Date();
	var message_date = String(oggi.getDate()).padStart(2,"0") + "/" + String(oggi.getMonth()+1).padStart(2,"0") + "/" + oggi.getFullYear();
	var name_sender = placeholder_mittente;
	var message_text = placeholder_messaggio;

var riga_answer = riga_answer_html("new", name_sender, message_text, message_date, false, true, '#fff','#f00', "riga_chat_nuova");

	$("#chat_answers_scroll").append(riga_answer);
	// difensivo: le dropdown mittente/destinatario della riga appena creata devono partire chiuse (gia' lo
	// sono di default via CSS display:none, ma qui lo forziamo esplicitamente per non dipendere da eventuali
	// stili inline residui, es. se il browser riusa/clona nodi con lo stesso id della riga precedente)
	$("#recipients_dropdown_new, #recipients_dropdown_dest_new").hide();
	// answer_opened e' 1: la risposta e' aperta/in composizione
	$("#chat_answer_new").css("background-color", "#2B6E0B");
	$("#select_recipient_text_new").css("color", "#d9d9d9").css("cursor", "pointer");
	proteggi_badge_chat_answer_new();
	nicescroll_answers();
	// porta in vista l'ultima risposta aggiunta
				//	var $scroll = $("#chat_answers_scroll");
				//	if ($scroll.getNiceScroll().length) $scroll.getNiceScroll(0).doScrollTop($scroll[0].scrollHeight, 200);

				//$("#chat_answers_scroll").getNiceScroll().doScrollPos(0, $("#chat_answers_scroll")[0].scrollHeight,7000);
	
	$("#chat_answers_scroll").animate({ scrollTop: $("#chat_answers_scroll")[0].scrollHeight }, 700);

	if (answer_opened == 1 || aperto_container_chat != 1) {

		// click sul placeholder "MESSAGGIO": lo svuota subito, cosi' si puo' scrivere senza doverlo
		// prima selezionare/cancellare a mano (stesso testo placeholder letto da aggiorna_btn_send_message)
		$("#testo_risposta_new").on("click", function() {
			var $testo = $(this);
			if ($testo.text().trim() === placeholder_messaggio) {
				// un div vuoto (senza nemmeno un <br>) collassa ad altezza 0 e la riga "sparisce":
				// si lascia un <br> cosi' la riga resta visibile e cliccabile, poi si posiziona il cursore dentro
				$testo.html("<br>");	
			}
		});

		$('#chat_answer_new').on('keydown', function(e) {
			if (e.which === 13) {
				e.preventDefault(); // Impedisce al browser di andare a capo normalmente
				// INVIO da solo invia la risposta (come nelle chat piu' comuni); SHIFT+INVIO resta per
				// andare a capo nel testo. Si invia solo se btn_send_message e' visibile, cioe' se
				// mittente e testo sono gia' compilati (stesso controllo di aggiorna_btn_send_message):
				// altrimenti INVIO da solo non fa nulla.
				if (!e.shiftKey) {
					if ($("#btn_send_message").is(":visible")) send_answer();
					return;
				}
				const documentFragment = window.getSelection().getRangeAt(0).createContextualFragment('<br>');
				window.getSelection().getRangeAt(0).insertNode(documentFragment);
				window.getSelection().modify('move', 'forward', 'character');
			}
				$("#chat_answers_scroll").getNiceScroll().resize();
				$("#chat_answers_scroll").animate({ scrollTop: $("#chat_answers_scroll")[0].scrollHeight }, 700);
				console.log("testo")
				// controllo esplicito di digitazione: il keydown fa comparire/aggiornare btn_send_message,
				// che poi resta fisso (vedi posiziona_btn_send_message); il setTimeout attende che il carattere
				// digitato sia effettivamente inserito nel contenteditable prima di controllare il testo
				setTimeout(aggiorna_btn_send_message, 0);

		});

				// conta i caratteri di testo_risposta_new esattamente come contatore_note fa per det_note:
				// oltre i 600 caratteri tronca il testo gia' digitato e illumina il contatore di rosso.
				// l'evento va agganciato a chat_answer_new (l'host di editing riconosciuto dal browser,
				// essendo testo_risposta_new un contenteditable annidato dentro un altro contenteditable)
				// e non a testo_risposta_new, altrimenti keyup/input non scattano durante la digitazione.
				// contatore_risposta_new e' scoped con l'id della riga "new": cosi' non punta mai al
				// contatore (ormai statico) di una chat_answer gia' salvata
				$("#chat_answer_new").on("keyup input", function() {
					var $testo = $("#testo_risposta_new");
					var $contatore = $("#contatore_risposta_new");
					var testo = $testo.text();
					if (testo.length > 600) {
						testo = testo.substring(0, 600);
						$testo.text(testo);
						var range = document.createRange();
						var sel = window.getSelection();
						range.selectNodeContents($testo[0]);
						range.collapse(false);
						sel.removeAllRanges();
						sel.addRange(range);
						$contatore.css("color", "rgb(255, 0, 0)");
					} else {
						$contatore.css("color", "#fff");
					}
					$contatore.text(testo.length + "-600");
					// testo_risposta_new puo' aver cambiato altezza (nuova riga/a capo): ANNULLA resta
					// comunque ancorato alla sua prima riga, vedi posiziona_btn_cancel_line_answer
					posiziona_btn_cancel_line_answer();
				});
		
		$("#btn_answer_chat").hide();
		$("#btn_archive_ticket").hide();
		// btn_cancel_line_answer resta nascosto finche' lo scorrimento non e' terminato,
		// cosi' non appare prima in basso per poi "saltare" in posizione
		$("#btn_cancel_line_answer").hide();
		setTimeout(function() {
			posiziona_ticket_aperto_btn(calcola_pos_ticket_aperto(ticket_corrente), parseFloat($("#container_chat").css("top")));
			$("#btn_cancel_line_answer").fadeIn();
		}, 250);
	} else {
		$('#chat_answer_new').off('keyup input');
		$("#btn_answer_chat").fadeIn();
		$("#btn_archive_ticket").fadeIn();
		$("#btn_cancel_line_answer").hide();

	}
	aggiorna_btn_send_message();
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
//funzione per cancellare la riga_answer in composizione (click su delete_chat_answer_svg)
function cancel_answer() {
	if (answer_opened != 1 || aperto_container_chat != 1) return;

	// rimuove l'intera riga_risposta della risposta non ancora salvata (quella in composizione)
	$("#chat_answers_scroll .answer_item:not(.chat_answer_new)").closest("#riga_chat_nuova").remove();
	rimuovi_protezione_badge_chat_answer_new();
	answer_opened = 0;
	// la riga (e le sue dropdown) e' stata appena rimossa dal DOM: se una dropdown mittente/destinatario era
	// aperta su di essa, i flag vanno chiusi qui, altrimenti restano stantii (vedi stesso commento in add_answer)
	aperta_lista_destinatari_chat = 0;
	idx_dropdown_destinatari_chat = null;
	tipo_dropdown_destinatari_chat = null;

	$("#btn_cancel_line_answer").hide();
	$("#btn_answer_chat").fadeIn();
	$("#btn_archive_ticket").fadeIn();

	nicescroll_answers();
	posiziona_ticket_aperto_btn(calcola_pos_ticket_aperto(ticket_corrente), parseFloat($("#container_chat").css("top")));
	aggiorna_btn_send_message();
}
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
// btn_send_message: sempre nascosto se container_chat e' chiuso o se non c'e' una risposta in composizione;
// visibile solo con risposta aperta e name_sender / message_text tutti compilati
function aggiorna_btn_send_message() {
	var mostra = false;
	if (aperto_container_chat == 1 && answer_opened == 1) {
		mostra = true;
		// si controllano solo le risposte ancora in composizione (le gia' salvate hanno la classe chat_answer_new)
		var $nuove = $("#chat_answers_scroll .answer_item:not(.chat_answer_new)");
		if ($nuove.length === 0) mostra = false;
		$nuove.each(function() {
			var nome = $(this).find(".chat_answer_sender_text").text().trim().toUpperCase();
			var testo = get_message_text(this).toUpperCase();
			// niente invio se vuoti o se sono ancora presenti i placeholder
			if (nome === "" || testo === "" || nome === placeholder_mittente || testo === placeholder_messaggio) mostra = false;
		});
	}
	var $btn = $("#btn_send_message");
	if (mostra) {
		posiziona_btn_send_message();
		if (!$btn.is(":visible")) $btn.stop(true, true).fadeIn();
		$("#chat_answers_scroll").getNiceScroll().hide(); // btn_send_message visibile: nicescroll bloccato
	} else {
		$btn.stop(true, true).hide().removeData("scroll_pos");
		$("#chat_answers_scroll").getNiceScroll().show(); // btn_send_message sparito: nicescroll di nuovo mostrato
	}
}
// btn_send_message allineato all'angolo in basso a destra dell'ultima riga_answer, e resta li' durante lo scroll
function posiziona_btn_send_message() {
	var $ultima = $("#chat_answers_scroll .answer_item").last();
	if ($ultima.length === 0) return;
	var r = $ultima[0].getBoundingClientRect();
	var c = $("#container_chat")[0].getBoundingClientRect();
	var $btn = $("#btn_send_message");
	place_chat_buttons();
	// il btn compare scorrendo (scrollLeft) da sinistra a destra, fermandosi allineato al bordo destro del chat_answer
	var stop_left = r.right - c.left - $btn.outerWidth();
	var scroll_pos = $btn.data("scroll_pos");
	if (scroll_pos === undefined) {
		// nuova comparsa: parte dal bordo sinistro di container_chat e scorre fino a stop_left, il top resta invariato
		var $anim = $({ scrollLeft: 0 });
		$btn.data("anim_obj", $anim);
		$btn.data("scroll_pos", 0);
		$anim.animate({ scrollLeft: stop_left }, {
			duration: tempo_transizioni,
			step: function(now) {
				$btn.data("scroll_pos", now);
				$btn.css("left", $("#container_chat")[0].getBoundingClientRect().left + now + 150);
			},
			complete: function() { $btn.removeData("anim_obj"); }
		});
	} else {
		// gia' comparso: resta fisso dov'e' (niente ricalcolo di left), altrimenti ogni variazione di layout
		// durante la digitazione (es. nicescroll che si nasconde/mostra, testo che va a capo) lo farebbe saltare
		return;
	}
}
// il btn_cancel_line_answer segue l'ultima riga_answer durante scorrimento (anche animato) e resize
$("#chat_answers_scroll").on("scroll", function() { if ($("#btn_cancel_line_answer").is(":visible")) posiziona_ticket_aperto_btn(calcola_pos_ticket_aperto(ticket_corrente), parseFloat($("#container_chat").css("top"))); });
// il controllo di comparsa/aggiornamento di btn_send_message e' affidato al keydown su #chat_answer_new
// (vedi add_answer): usare "input" qui riposizionava il bottone ad ogni carattere digitato, facendolo saltare

///////////////////////////////////////////////////////////////////////////////////////////////////////	/////////////////////////////////////////////////////////////////////////////////////////////////////////
///funzione per salvare le risposte dentro i ticket aperti 
// numero di riga_answer contenute in una stringa risposte (righe separate da "|", come costruita in send_answer)
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
//funzione per ridurre il numero dei caratteri se le risposte superano le 100 vignette
function decrease_size_carachter(stringa, id_ticket) {
	contatore_risposte = conta_risposte(stringa);
	var font_size = (contatore_risposte > 99) ? 35 : 45;
	$("#riga_ticket_reply_" + id_ticket + " .cont_numero_reply").css("font-size", font_size + "px");
}
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
function conta_risposte(stringa) {
	if (!stringa) return 0;
	return String(stringa).split("|").filter(function(riga) { return riga.trim() !== ""; }).length;
	
}

///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
function hide_btn_archive(id_ticket) {

	contatore_risposte = parseInt($("#riga_ticket_reply_" + id_ticket + " .cont_numero_reply").text(), 10) || 0;

	if (contatore_risposte = 0) {
		$("#btn_archive_ticket").fadeIn();
	} 

}
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
// nomi dei destinatari del ticket: letti dai tag in riga_infobar, con fallback sulla colonna destinatari (Ticket[i][7])
function get_nomi_destinatari_ticket(id_ticket) {
	var nomi = $("#riga_infobar_" + id_ticket + " .tag_nome_tecnico").map(function() {
		return $(this).text().trim();
	}).get();
	if (nomi.length === 0) {
		for (var i = 0; i < Ticket.length; i++) {
			if (String(Ticket[i][0]) === String(id_ticket)) {
				nomi = String(Ticket[i][7] || "").split(",");
				break;
			}
		}
	}
	return nomi.map(function(n) { return n.trim(); }).filter(function(n) { return n; });
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
// nomi dei destinatari scelti per le risposte in composizione (badge select_recipient_message, data-destinatario
// impostato da seleziona_destinatario): a differenza di get_nomi_destinatari_ticket, qui ogni risposta ha il
// proprio destinatario (la mail della singola risposta), non quelli assegnati all'intero ticket
function get_destinatari_chat(id_ticket) {
	var destinatari = $("#chat_answers_scroll .answer_item:not(.chat_answer_new) .chat_answer_recipient").map(function() {
		return ($(this).attr("data-destinatario") || "").trim();
	}).get();
	return destinatari.filter(function(n) { return n; });
}
///////////////////////////////////////////////////////////////////////////////////////////////
function send_answer() {



	// 1 - si invia solo se c'e' una risposta in composizione su un ticket aperto
	if (answer_opened != 1 || ticket_corrente === null) return;

	// 1b - serve un destinatario scelto per la risposta (badge select_recipient_message, vedi get_destinatari_chat):
	// non piu' i destinatari del ticket (get_nomi_destinatari_ticket), ogni risposta manda la mail solo al
	// proprio destinatario (vedi send_notification_message)
	if (get_destinatari_chat(ticket_corrente).length === 0) {
		alert("Nessun destinatario selezionato: impossibile inviare la risposta.");
		return;
	}

	// 2 - per ogni risposta: nome mittente ; testo messaggio ; data (ISO)[::destinatario], separati da ";"
	// il destinatario (badge select_recipient_message, vedi seleziona_destinatario_chat) e' appeso alla data con
	// "::" invece di un altro ";": il testo del messaggio puo' contenere ";" (vedi get_message_text/parsing in
	// carica_risposte_salvate, che isola il testo tra il primo campo (nome) e l'ultimo), mentre data e destinatario
	// non possono contenerne, cosi' "::" resta un separatore univoco. E' l'unico modo per far ricomparire il nome
	// del destinatario (select_recipient_text_<idx>) quando il ticket viene riaperto: save_answer.php isola
	// questo suffisso prima di validare la data, cosi' non la fa piu' rifiutare (vedi relativo commento li')
	var righe = [];
	var $nuove = $("#chat_answers_scroll .answer_item:not(.chat_answer_new)"); // solo le risposte non ancora salvate
	$nuove.each(function() {
		var idx = this.id.replace("chat_answer_", "");
		var data_destinatario = $("#select_recipient_message_" + idx).attr("data-destinatario") || "";
		var data_e_dest = converti_data_ISO(getVal("#message_date_" + idx).trim());
		if (data_destinatario) data_e_dest += "::" + data_destinatario;
		var tipo_risposta = [
			$("#name_sender_text_" + idx).text().trim().toUpperCase(),
			get_message_text(this).toUpperCase(),
			data_e_dest
		].join(";");
		righe.push(tipo_risposta);
	});

	// 3 - la stringa completa (righe separate da "|") viene inviata all'endpoint, che si occupa dello split
	if (righe.length === 0) return;
	var dati = {
		ID: ticket_corrente,
		risposte_stringa: righe.join("|")
	};

	// 4 - salvataggio sul database
	$("#btn_send_message").stop(true, true).hide(); // sparisce subito al click (evita doppi invii)
	$.ajax({
		url: 'save_answer.php',
		type: 'POST',
		contentType: 'application/json; charset=utf-8',
		data: JSON.stringify(dati),
		dataType: 'json',
		success: function(response) {
			if (!(response && response.success)) {
				console.error('Errore salvataggio risposta:', response && response.error);
			
				//cliccato_ticket(ticket_corrente);
				aggiorna_btn_send_message();
				return;
			}
			// aggiorno la copia locale del ticket (colonna risposte)
			for (var i = 0; i < Ticket.length; i++) {
				if (String(Ticket[i][0]) === String(ticket_corrente)) {
					// si usa il valore "risposte" restituito dal server (autoritativo, letto dal DB dopo il salvataggio)
					// invece di concatenare qui la stringa locale: se un altro utente ha risposto nel frattempo allo
					// stesso ticket, la copia locale di Ticket[i][9] sarebbe disallineata e il conteggio sbagliato
					Ticket[i][9] = response.risposte;
					// aggiorno cont_numero_reply con il numero esatto di risposte salvate
					contatore_risposte = conta_risposte(Ticket[i][9]);
					$("#riga_ticket_reply_" + ticket_corrente + " .cont_numero_reply").text(contatore_risposte);
					decrease_size_carachter(Ticket[i][9], ticket_corrente);
					break;
				}
		
			
			}
			// risposte salvate: non piu' in composizione (il testo del messaggio e' editabile direttamente sul chat_answer)
			$nuove.addClass("chat_answer_new").attr("contenteditable", "false").find(".chat_answer_sender_text").attr("contenteditable", "false");
			// la riga non e' piu' quella "new" in composizione: l'observer anti-cancellazione dei badge
			// (vedi add_answer) va spento, altrimenti resterebbe agganciato al nodo ora rinominato sotto
			rimuovi_protezione_badge_chat_answer_new();
			// answer_opened torna a 0: il background-color di message_text torna vuoto;
			// il color era #fff (leggibile sullo sfondo verde di composizione, vedi add_answer) e va resettato
			// a #000000 (colore delle chat_answer salvate), altrimenti il testo resta bianco su sfondo bianco
			// e sparisce alla vista; il contatore_risposta ha un inline style proprio (piu' specifico del
			// colore ereditato dal genitore) quindi va aggiornato esplicitamente
			$nuove.css({ "background-color": "", "color": "#f00" });
			$nuove.find("[id^='contatore_risposta_']").css("color", "#ffffff");
			// gli id della riga in composizione sono sempre "..._new" (vedi riga_answer_html/add_answer): se non
			// vengono resi permanenti qui, la prossima risposta aggiunta riusa gli stessi id, li duplica nel DOM,
			// e $("#chat_answer_new")/$("#testo_risposta_new")/ecc. finiscono per selezionare questa riga gia'
			// salvata invece di quella nuova (es. lo sfondo verde di composizione appare sulla riga sbagliata)
			$nuove.each(function() {
				var vecchio_idx = this.id.replace("chat_answer_", "");
				var nuovo_idx = $("#chat_answers_scroll .answer_item").index(this) + 1;
				$(this).find("[id$='_" + vecchio_idx + "']").addBack().each(function() {
					this.id = this.id.slice(0, -vecchio_idx.length) + nuovo_idx;
				});
			});
			risposte_salvate_html[ticket_corrente] = $("#chat_answers_scroll .chat_answer_new").map(function() { return this.outerHTML; }).get().join("");
			answer_opened = 0;
			$("#btn_answer_chat").fadeIn();
			$("#btn_archive_ticket").fadeIn();
			$("#close_open_ticket").fadeOut();
			aggiorna_btn_send_message();
			send_notification_answer($nuove);
			// il ticket si chiude in automatico dopo l'invio: close_ticket() resetta aperto_det_ticket/
			// ticket_corrente nel modo "ufficiale" (stesso percorso della X) e anima la chiusura
			close_ticket();
		},
		error: function(xhr, status, error) {
			console.error('Errore ajax save_answer:', status, error, xhr.responseText);
			aggiorna_btn_send_message();

		},
		complete: function() {
			// ritardato di tempo_transizioni: caricaTicket() ricostruisce da zero tutto #lista_ticket
			// (populate_ticket_page(), vedi li') distruggendo e ricreando #container_chat. Chiamandolo
			// subito qui andava in race con l'animazione di chiusura appena avviata da close_ticket()
			// (stessa durata tempo_transizioni): il rebuild arrivava a meta' animazione, i vecchi nodi
			// venivano rimossi dal DOM mentre l'animazione ci stava ancora operando sopra, e il nuovo
			// #container_chat restava fuori sincronia con aperto_container_chat/ticket_corrente - la
			// risposta appena salvata non si vedeva piu' e il ticket non si riapriva correttamente.
			setTimeout(caricaTicket, tempo_transizioni);
		}
		  
			
	});
		$("#btn_cancel_line_answer").fadeOut(); 
}
///////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
///funzione per mandare il mail_remind, sia a mano (pulsante RICORDA, senza argomenti: usa ticket_corrente)
///sia in automatico (richiamata da populate_ticket_page con l'id della riga in ritardo)
function remind_ticket(id_ticket)  {

	var id = (typeof id_ticket !== "undefined" && id_ticket !== null) ? id_ticket : ticket_corrente;
	if (id === null) return;

	// 1 - nomi dei destinatari a cui e' stato assegnato il ticket (vedi get_nomi_destinatari_ticket)
	var nomi_destinatari = get_nomi_destinatari_ticket(id);
	if (nomi_destinatari.length === 0) {
		console.warn("remind_ticket: nessun destinatario per il ticket " + id);
		return;
	}

	// risolvo le email dei destinatari trovati
	var destinatari_email = [];
	for (var i = 0; i < nomi_destinatari.length; i++) {
		var nome = nomi_destinatari[i];
		var email_trovata = trova_mail_tecnico(nome);
		if (email_trovata) {
			destinatari_email.push({ nome: nome, email: email_trovata });
		} else {
			console.warn("remind_ticket: nessuna mail per '" + nome + "'");
		}
	}

	if (destinatari_email.length === 0) {
		console.warn("remind_ticket: nessuna email valida per il ticket " + id);
		return;
	}

	// 2 - l'endpoint manda subito la mail (oggetto "URGENTE: " + titolo, corpo = descrizione del ticket,
	// letti dal server dalla riga del ticket al momento dell'invio) e marca il ticket come "reminder inviato"
	$.ajax({
		url: 'send_mail_reminder.php',
		type: 'POST',
		data: {
			id_ticket: id,
			destinatari: JSON.stringify(destinatari_email)
		},
		dataType: 'json',
		success: function(response) {
			try {
				var res = (typeof response === 'string') ? JSON.parse(response) : response;
				if (res && res.status === 'error') {
					console.error("remind_ticket: errore server: " + res.message);
					return;
				}
				console.log("remind_ticket: mail di reminder inviata per il ticket " + id);
				show_anima_ticket();
				// aggiorno la copia locale del ticket con la nuova data/stato di reminder, senza un
				// populate_ticket_page() completo: ricostruirebbe riga_ticket_X/container_chat e
				// chiuderebbe visivamente il ticket eventualmente aperto da cliccato_ticket
				for (var i = 0; i < Ticket.length; i++) {
					if (String(Ticket[i][0]) === String(id)) {
						Ticket[i][4] = res.remind_data;
						Ticket[i][10] = res.mail_reminder;
						break;
					}
				}
				$("#riga_ticket_" + id).attr("data-mail-reminder", res.mail_reminder);
			} catch(e) {
				console.error("remind_ticket: risposta server non valida", e);
			}
		},
		error: function(xhr, status, error) {
			console.error("remind_ticket: errore ajax", status, error, xhr.responseText);
		}
	});
}
///////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
///funzione per mandare la notifica alla mail del destinatario scelto per ogni risposta (dropdown aperta da
///select_recipient_message, selezione fatta con seleziona_destinatario): niente piu' controllo sui destinatari
///del ticket, ogni risposta ha il proprio destinatario, letto riga per riga da send_notification_message
///$risposte: le .answer_item (jQuery) appena salvate
function send_notification_answer($risposte) {

	if (!$risposte || $risposte.length === 0 || ticket_corrente === null) return;

	// titolo del ticket aperto (letto dalle colonne del ticket corrente)
	var titolo_ticket = "";
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) === String(ticket_corrente)) {
			titolo_ticket = Ticket[i][1];
			break;
		}
	}

	send_notification_message(titolo_ticket, $risposte);
}
////////////////////////////////////////////////////////////////////////////////////////////
///funzione che per ogni risposta appena salvata risolve la mail di uno o piu' destinatari scelti con
///seleziona_destinatario_chat (letti da data-destinatario su .chat_answer_recipient, non dal mittente/name_sender_text
///ne' dai destinatari del ticket) e manda l'oggetto "Risposta a ticket <titolo> da <mittente>" con il testo della risposta
function send_notification_message(titolo_ticket, $risposte) {

	if (typeof csrf_token === 'undefined' || !csrf_token) {
		console.error("send_notification_message: token di sicurezza mancante");
		return;
	}

	$risposte.each(function() {
		var idx = this.id.replace("chat_answer_", "");
		// mittente: solo testo/visualizzazione (badge name_sender), non determina mai il destinatario della mail
		var name_sender = $("#name_sender_text_" + idx).text().trim();
		// destinatario: uno o piu' nomi separati da "," scelti dalla dropdown "dest" (select_recipient_message),
		// vedi seleziona_destinatario_chat
		var destinatario = $(this).closest(".riga_risposta").find(".chat_answer_recipient").attr("data-destinatario") || "";
		var descrizione_risposta = get_message_text(this);

		if (destinatario === "" || descrizione_risposta === "") {
			console.warn("send_notification_message: destinatario o testo risposta vuoto");
			return;
		}

		// destinatario puo' contenere piu' nomi separati da "," (vedi seleziona_destinatario_chat, ora
		// multi-selezionabile sulla dropdown "dest"): si risolve la mail di ognuno, stesso schema di
		// send_notification_ticket, e si manda una sola chiamata con l'intero batch
		var nomi_destinatari = destinatario.split(",").map(function(n){ return n.trim(); }).filter(function(n){ return n; });
		var emails_da_inviare = [];
		for (var i = 0; i < nomi_destinatari.length; i++) {
			var email_trovata = trova_mail_tecnico(nomi_destinatari[i]);
			if (email_trovata) {
				emails_da_inviare.push({ nome: nomi_destinatari[i], email: email_trovata });
			} else {
				console.warn("send_notification_message: nessuna mail per '" + nomi_destinatari[i] + "'");
			}
		}

		if (emails_da_inviare.length === 0) {
			console.warn("send_notification_message: nessuna email valida per '" + destinatario + "'");
			return;
		}

		$.ajax({
			url: 'send_message_answer.php',
			type: 'POST',
			data: {
				csrf_token: csrf_token,
				destinatari: JSON.stringify(emails_da_inviare),
				titolo_ticket: titolo_ticket,
				name_sender: name_sender,
				message_text: descrizione_risposta
			},
			dataType: 'json',
			success: function(response) {
				try {
					var res = (typeof response === 'string') ? JSON.parse(response) : response;
					if (res && res.status === 'error') {
						console.error("send_notification_message: errore server: " + res.message);
						return;
					}
					console.log("send_notification_message: notifica inviata a " + destinatario);
					if (res && res.errori && res.errori.length) {
						console.warn("send_notification_message: invii falliti: " + res.errori.join("; "));
					}
				} catch(e) {
					console.error("send_notification_message: risposta server non valida", e);
				}
			},
			error: function(xhr, status, error) {
				console.error("send_notification_message: errore ajax", status, error);
			}
		});
	});
}



////////////////////////////////////////////////////////////////////////////////////////////
// risposte salvate per ticket (html delle righe gia' inviate), ripristinate quando il ticket viene riaperto
var risposte_salvate_html = {};
// ripristina in container_chat le riga_answer salvate del ticket aperto
// le risposte vengono lette dalla colonna risposte del ticket (Ticket[i][9]): "nome;testo;aaaa-mm-gg|nome;testo;aaaa-mm-gg|..."
function carica_risposte_salvate(id_ticket) {
	var html = "";
	for (var i = 0; i < Ticket.length; i++) {
		if (String(Ticket[i][0]) !== String(id_ticket)) continue;
		var stringa = Ticket[i][9];
		if (stringa) {
			var n = 0;
			String(stringa).split("|").forEach(function(riga) {
				if (riga.trim() === "") return;
				var parti = riga.split(";");
				var nome = parti.shift();
				var data = parti.length > 1 ? parti.pop() : "";
				var testo = parti.join(";");
				// "::destinatario" appeso alla data da send_answer (vedi relativo commento): se assente
				// (righe salvate prima di questa modifica) destinatario resta vuoto, come prima
				var destinatario = "";
				var sep_dest = data.lastIndexOf("::");
				if (sep_dest !== -1) {
					destinatario = data.substring(sep_dest + 2);
					data = data.substring(0, sep_dest);
				}
				var m = /^(\d{4})-(\d{2})-(\d{2})/.exec(data);
				if (m) data = m[3] + "/" + m[2] + "/" + m[1];
				n++;
				html += riga_answer_html(n, escape_html_risposta(nome), escape_html_risposta(testo), escape_html_risposta(data), true, false, '#000000',"#ffffff", "", escape_html_risposta(destinatario) );
			});
		}
		break;
	}
	$("#chat_answers_scroll").html(html);
	nicescroll_answers();
	attiva_nicescroll_destinatari_chat();
}
function escape_html_risposta(s) {
	return $("<div>").text(s || "").html();
}

/* ===== Slider date ticket (#procione) (main071.php righe 17222-17389) ===== */
	// gg/mm/aaaa da un timestamp (valore dello slider #procione, vedi trova_ticket_max_min_)
	function formatta_data_slider(timestamp) {
		var d = new Date(timestamp);
		var gg = String(d.getDate()).padStart(2, "0");
		var mm = String(d.getMonth() + 1).padStart(2, "0");
		return gg + "/" + mm + "/" + d.getFullYear();
	}
	var UN_GIORNO_MS = 86400000;
	// etichette delle due maniglie (span .slider-tip-da e .slider-tip-a creati in crea_slider): "DA" sulla
	// data minima, "A" sulla data massima
	function aggiorna_slider_tip(slider_el, valore_min, valore_max) {
		var handles = $(slider_el).find('.ui-slider-handle');
		handles.eq(0).find('.slider-tip-da').text('DA ' + formatta_data_slider(valore_min));
		handles.eq(1).find('.slider-tip-a').text('A ' + formatta_data_slider(valore_max));
	}
	// filtra i ticket con data (campo [3]) compresa nel range scelto sullo slider (estremi inclusi) e
	// ridisegna la lista: stesso meccanismo ticket_filtrati + populate_ticket_page gia' usato altrove
	// (es. filtra_destinatario, la vecchia trova_ticket_max_min(giorno))
	function filtra_ticket_per_range_slider(timestamp_min, timestamp_max) {
		ticket_filtrati = Ticket.filter(function(riga) {
			var t = data_ticket_obj(riga).getTime();
			return t >= timestamp_min && t <= timestamp_max;
		});
		populate_ticket_page();
	}
	// click (o invio da tastiera: la maniglia ha gia' tabindex di suo, assegnato da jquery-ui) sulla maniglia
	// "DA": avvicina la maniglia minima a quella massima di un giorno, restringendo il range da sinistra.
	// Il drag resta quello di sempre (vedi slide/stop in crea_slider).
	function restringi_slider_da() {
		var $procione = $("#procione");
		var valori = $procione.slider("values");
		// guardia: se "valori" non e' una coppia di numeri validi, non scrivere NaN nello slider - jquery-ui
		// lo terrebbe in memoria e romperebbe qualunque trascinamento successivo (vedi _mouseCapture, che
		// confronta that.values(i) per capire quale maniglia e' piu' vicina al click: con un NaN in mezzo il
		// confronto fallisce sempre e closestHandle resta undefined)
		if (!valori || valori.length < 2 || isNaN(valori[0]) || isNaN(valori[1])) {
			console.warn("restringi_slider_da: valori slider non validi, ignoro il click", valori);
			return;
		}
		var nuovo_min = Math.min(valori[0] + UN_GIORNO_MS, valori[1] - UN_GIORNO_MS);
		$procione.slider("values", 0, nuovo_min);
		aggiorna_slider_tip($procione[0], nuovo_min, valori[1]);
		filtra_ticket_per_range_slider(nuovo_min, valori[1]);
	}
	// click (o invio da tastiera: la maniglia ha gia' tabindex di suo, assegnato da jquery-ui) sulla maniglia
	// "A": avvicina la maniglia massima a quella minima di un giorno, restringendo il range da destra.
	// Il drag resta quello di sempre (vedi slide/stop in crea_slider).
	function restringi_slider_a() {
		var $procione = $("#procione");
		var valori = $procione.slider("values");
		if (!valori || valori.length < 2 || isNaN(valori[0]) || isNaN(valori[1])) {
			console.warn("restringi_slider_a: valori slider non validi, ignoro il click", valori);
			return;
		}
		var nuovo_max = Math.max(valori[1] - UN_GIORNO_MS, valori[0] + UN_GIORNO_MS);
		$procione.slider("values", 1, nuovo_max);
		aggiorna_slider_tip($procione[0], valori[0], nuovo_max);
		filtra_ticket_per_range_slider(valori[0], nuovo_max);
	}
	// esegue cambia_valore (restringi_slider_da/a: cambia il VALORE/range, invariato) e anima la transizione
	// visiva della maniglia SENZA toccare mai "left" a mano: aggiunge solo una classe con una CSS transition
	// (vedi giovanni_test.css .ui-slider-handle-animata), cosi' quando jquery-ui sposta la maniglia alla nuova
	// posizione (dentro cambia_valore, via slider("values", ...)) il browser anima da solo il cambiamento.
	// E' jquery-ui l'UNICO codice che scrive "left": prima leggevamo/scrivevamo "left" manualmente con
	// $.animate() e questo mandava in conflitto lo stato interno dello slider, rompendo il drag successivo
	// (vedi l'errore "_mouseCapture" / "Cannot read properties of undefined (reading 'toggleClass')"). La
	// classe viene tolta poco dopo, cosi' un trascinamento vero resta sempre istantaneo, non "rubberizzato"
	function anima_spostamento_maniglia($handle, cambia_valore) {
		$handle.addClass("ui-slider-handle-animata");
		cambia_valore();
		setTimeout(function () {
			$handle.removeClass("ui-slider-handle-animata");
		}, 220);
	}
	// true appena dopo un trascinamento reale della maniglia (vedi start/slide/stop in crea_slider): serve a
	// ignorare il click sintetico che il browser genera comunque al rilascio, per non sovrapporre lo scatto
	// di un giorno al trascinamento appena fatto dall'utente
	var ignora_prossimo_click_maniglia = false;
	// click (o invio da tastiera) sullo span "DA": anima l'intera maniglia minima verso destra, avvicinandola
	// alla maniglia massima, mentre restringi_slider_da (invariata) si occupa del range di date
	function animate_span_right() {
		if (ignora_prossimo_click_maniglia) return;
		var $handle = $("#procione .ui-slider-handle").eq(0);
		anima_spostamento_maniglia($handle, restringi_slider_da);
	}
	// click (o invio da tastiera) sullo span "A": anima l'intera maniglia massima verso sinistra, avvicinandola
	// alla maniglia minima, mentre restringi_slider_a (invariata) si occupa del range di date
	function animate_span_left() {
		if (ignora_prossimo_click_maniglia) return;
		var $handle = $("#procione .ui-slider-handle").eq(1);
		anima_spostamento_maniglia($handle, restringi_slider_a);
	}
//////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////
  function crea_slider() {
  trova_ticket_max_min_(Ticket);

  // se Ticket e' vuoto (o non ancora ricaricato) trova_ticket_max_min_ ritorna senza valorizzare
  // ticket_min_day/ticket_max_day: passarli non validi a jquery-ui manda in errore interno lo slider
  // (vedi sotto) e blocca tutta la funzione chiamante (mostra_barra_ticket, quindi caricaTicket/caricaMagazzino),
  // lasciando a meta' il cambio di sezione (es. #container_warehouse mai nascosto). Meglio non toccare
  // lo slider finche' non abbiamo un range valido.
  

  var $procione = $("#procione");

  // se lo slider e' gia' inizializzato, lo si ricrea da zero invece di aggiornarne le option: jquery-ui,
  // aggiornando min/max/values/step insieme su un'istanza esistente (_setOptions -> _setOption ->
  // _calculateNewMax -> _precision -> _precisionOf), puo' trovare uno stato intermedio incoerente e
  // lanciare "Cannot read properties of undefined (reading 'toString')" dentro _precisionOf. Essendo
  // un'eccezione non gestita, interrompe l'intera mostra_barra_ticket()/caricaTicket() a meta', e tutto
  // quello che viene dopo (fadeOut di container_warehouse, fadeIn di container_ticket) non viene mai
  // eseguito: e' la causa del bug per cui riaprendo ticket dopo magazzino il magazzino restava visibile.
  // Distruggere e ricreare lo slider ogni volta evita del tutto questo percorso interno a rischio.
  if ($procione.hasClass("ui-slider")) {
    $procione.slider("destroy");
  }

  $procione.slider({
    range: true,
    min: ticket_min_day,
    max: ticket_max_day,
    step: UN_GIORNO_MS,
    values: [ticket_min_day, ticket_max_day],

    // dopo un trascinamento reale (mousedown + movimento + mouseup) il browser genera comunque un evento
    // "click" sintetico sulla maniglia: senza questo accorgimento animate_span_right/left lo intercettano e
    // sovrascrivono con un salto di un giorno la posizione appena raggiunta trascinando. "start" azzera il
    // flag, "slide" lo alza solo se il valore e' davvero cambiato muovendo il mouse (un click fermo sulla
    // maniglia non sposta nulla, quindi "slide" non scatta mai), "stop" lo resetta con un setTimeout(…,0)
    // cosi' il click sintetico - sparato sincrono subito dopo "stop" - lo trova ancora alzato e viene ignorato
    start: function (event, ui) {
      ignora_prossimo_click_maniglia = false;
    },

    create: function (event, ui) {
      var handles = $(this).find(".ui-slider-handle");

      handles.eq(0)
        .append('<span class="slider-tip slider-tip-da">' +
          $(this).slider("values", 0) + '</span>')
        .on("click", animate_span_right)
        .on("keydown", function (event) {
          if (event.keyCode === 13) animate_span_right();
        });

      handles.eq(1)
        .addClass("ui_slider_handle_right")
        .append('<span class="slider-tip slider-tip-a" style="width: 100px"></span>')
        .on("click", animate_span_left)
        .on("keydown", function (event) {
          if (event.keyCode === 13) animate_span_left();
        });
    },

    slide: function (event, ui) {
      ignora_prossimo_click_maniglia = true;
      aggiorna_slider_tip(this, ui.values[0], ui.values[1]);
    },

    stop: function (event, ui) {
      filtra_ticket_per_range_slider(ui.values[0], ui.values[1]);
      setTimeout(function () { ignora_prossimo_click_maniglia = false; }, 0);
    }
  });

  aggiorna_slider_tip($procione[0], ticket_min_day, ticket_max_day);
}
</script>

