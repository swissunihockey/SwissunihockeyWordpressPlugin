<?php

defined( 'ABSPATH' ) || exit;

function swissunihockey_render_help() {

	$components = array(
		array(
			'title'       => 'Ligaspiele',
			'description' => 'Zeigt die Spiele einer Liga oder Gruppe an. Die Ligazugehörigkeit kann automatisch anhand der Team-ID ermittelt werden.',
			'name'        => 'uniho-league-games',
			'example'     => '[swissunihockey component="uniho-league-games" team-id="429494"]',
			'alternative' => '[swissunihockey component="uniho-league-games" league="3" game-class="21" group="Gruppe 1"]',
		),
		array(
			'title'       => 'Teamspiele nach Verein',
			'description' => 'Zeigt die Spiele aller Teams eines Vereins, gruppiert nach Mannschaft.',
			'name'        => 'uniho-club-team-games',
			'example'     => '[swissunihockey component="uniho-club-team-games" club-id="467" page-size="6"]',
		),
		array(
			'title'       => 'Teamspiele',
			'description' => 'Zeigt die vergangenen und kommenden Spiele eines einzelnen Teams.',
			'name'        => 'uniho-team-games',
			'example'     => '[swissunihockey component="uniho-team-games" team-id="429494" page-size="5"]',
		),
		array(
			'title'       => 'Vereinsspiele',
			'description' => 'Zeigt die Spiele eines Vereins in einer Wochenübersicht.',
			'name'        => 'uniho-club-games',
			'example'     => '[swissunihockey component="uniho-club-games" club-id="467"]',
		),
		array(
			'title'       => 'Rangliste',
			'description' => 'Zeigt die Rangliste einer Liga oder Gruppe an. Die Team-ID kann zur automatischen Ermittlung der Ligazugehörigkeit verwendet werden.',
			'name'        => 'uniho-ranking',
			'example'     => '[swissunihockey component="uniho-ranking" team-id="429494"]',
			'alternative' => '[swissunihockey component="uniho-ranking" league="3" game-class="21" group="Gruppe 1" view="full"]',
		),
		array(
			'title'       => 'Mobiliar Topscorer',
			'description' => 'Zeigt die Mobiliar Topscorer an. Optional kann nach einem Verein gefiltert werden.',
			'name'        => 'uniho-mobiliar-topscorer',
			'example'     => '[swissunihockey component="uniho-mobiliar-topscorer"]',
			'alternative' => '[swissunihockey component="uniho-mobiliar-topscorer" club-id="467"]',
		),
		array(
			'title'       => 'Teamübersicht',
			'description' => 'Zeigt die Mannschaften eines Vereins an.',
			'name'        => 'uniho-teams',
			'example'     => '[swissunihockey component="uniho-teams" mode="by_club" club-id="467"]',
		),
		array(
			'title'       => 'Teamdetails',
			'description' => 'Zeigt die Detailinformationen eines einzelnen Teams an.',
			'name'        => 'uniho-team',
			'example'     => '[swissunihockey component="uniho-team" team-id="429494"]',
		),
		array(
			'title'       => 'Spielerliste',
			'description' => 'Zeigt die Spielerliste eines Teams an.',
			'name'        => 'uniho-team-players',
			'example'     => '[swissunihockey component="uniho-team-players" team-id="429494"]',
		),
		array(
			'title'       => 'Teamstatistiken',
			'description' => 'Zeigt die verfügbaren Statistiken eines Teams an.',
			'name'        => 'uniho-team-statistics',
			'example'     => '[swissunihockey component="uniho-team-statistics" team-id="429494"]',
		),
		array(
			'title'       => 'Zuschauerstatistiken',
			'description' => 'Zeigt die Zuschauerstatistiken der entsprechenden Liga und Spielklasse an.',
			'name'        => 'uniho-team-visitors',
			'example'     => '[swissunihockey component="uniho-team-visitors" team-id="429494"]',
		),
	);

	$supported = swissunihockey_supported_components();

	?>

	<hr>

	<h2>Anleitung – Web Components einbinden</h2>

	<p>
		Mit Swissunihockey Web Components können Sie offizielle
		Spielpläne, Resultate, Ranglisten und Statistiken von
		swiss unihockey direkt auf Ihrer WordPress-Webseite anzeigen.
	</p>

	<h3>1. Vereins- und Team-IDs finden</h3>

	<p>
		Für die meisten Web Components benötigen Sie die ID Ihres
		Vereins oder Teams. Diese finden Sie im offiziellen ID-Finder.
	</p>

	<p>
		<a class="button button-secondary"
		   href="https://www.swissunihockey.ch/de/administration/services/vereins-ids-finder-fuer-web-component/"
		   target="_blank"
		   rel="noopener noreferrer">
			Vereins- und Team-ID-Finder öffnen
		</a>
	</p>

	<h3>2. Web Component auf einer Seite hinzufügen</h3>
    <p>Im Blockeditor nach «Swissunihockey» suchen, den Block hinzufügen und die Komponente sowie ihre IDs auswählen. Alternativ den unten beschriebenen Shortcode verwenden.</p>

    <p><strong>Swissunihockey-Block nicht sichtbar?</strong></p>

    <p>Einige WordPress-Themes schränken die verfügbaren Blöcke ein. Aktiviere in diesem Fall oben die Theme-Kompatibilität, speichere die Einstellungen und lade den Blockeditor neu. Das Plugin unterstützt sowohl PHP- als auch JavaScript-basierte Blocklisten. Bestehende Blöcke bleiben erhalten. Bei speziellen Theme-Einschränkungen kann eine zusätzliche Anpassung erforderlich sein.</p>

	<ol>
		<li>Öffnen Sie im WordPress-Backend den Menüpunkt Seiten.</li>
		<li>Erstellen Sie eine neue Seite oder bearbeiten Sie eine bestehende Seite.</li>
		<li>Klicken Sie im WordPress-Editor auf das Plus-Symbol (+).</li>
		<li>Suchen Sie nach dem Block «Shortcode».</li>
		<li>Fügen Sie den Shortcode-Block hinzu.</li>
		<li>Kopieren Sie einen der unten aufgeführten Shortcodes in den Block.</li>
		<li>Ersetzen Sie die Beispiel-IDs durch Ihre eigenen Vereins- oder Team-IDs.</li>
		<li>Speichern oder veröffentlichen Sie die Seite.</li>
		<li>Öffnen Sie die veröffentlichte Seite, um die Web Component anzuzeigen.</li>
	</ol>

	<p>
		<strong>Hinweis:</strong>
		Die Web Components werden auf der veröffentlichten Seite
		angezeigt. Im WordPress-Editor selbst ist möglicherweise
		nur der Shortcode sichtbar.
	</p>

	<h3>3. Saison festlegen</h3>

	<p>
		Die Saison wird durch das Startjahr angegeben.
		Für die Saison 2025/26 verwenden Sie beispielsweise
		<code>season="2025"</code>.
	</p>

	<p>
		Wird keine Saison angegeben, verwendet das Plugin die oben
		hinterlegte Standardsaison. Ist diese leer, wird die Saison
		automatisch ermittelt. Der Saisonwechsel erfolgt im Juli.
	</p>

	<p>Beispiel mit festgelegter Saison:</p>

	<p>
		<code>[swissunihockey component="uniho-ranking" team-id="429494" season="2025"]</code>
	</p>

	<h2>4. Verfügbare Web Components</h2>

	<p>
		Kopieren Sie den gewünschten Shortcode und passen Sie die
		IDs entsprechend Ihrem Verein oder Team an.
	</p>

	<?php foreach ( $components as $index => $component ) : ?>

		<div class="card">

			<h3>
				<?php echo esc_html( ( $index + 1 ) . '. ' . $component['title'] ); ?>
			</h3>

			<p>
				<?php echo esc_html( $component['description'] ); ?>
			</p>

			<p><strong>Shortcode:</strong></p>

			<p>
				<textarea class="large-text code"
				          rows="2"
				          readonly
				          aria-label="<?php echo esc_attr( $component['title'] . ' Shortcode' ); ?>"><?php echo esc_textarea( $component['example'] ); ?></textarea>
			</p>

			<?php if ( ! empty( $component['alternative'] ) ) : ?>

				<p><strong>Alternative Verwendung:</strong></p>

				<p>
					<textarea class="large-text code"
					          rows="2"
					          readonly
					          aria-label="<?php echo esc_attr( $component['title'] . ' alternativer Shortcode' ); ?>"><?php echo esc_textarea( $component['alternative'] ); ?></textarea>
				</p>

			<?php endif; ?>

			<p>
				<strong>Unterstützte Attribute:</strong>
				<?php
				echo esc_html(
					implode(
						', ',
						$supported[ $component['name'] ] ?? array()
					)
				);
				?>
			</p>

		</div>

	<?php endforeach; ?>

	<h2>5. Erklärung der Attribute</h2>

	<table class="widefat striped">
		<thead>
			<tr>
				<th>Attribut</th>
				<th>Beschreibung</th>
				<th>Beispiel</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td><code>club-id</code></td>
				<td>ID des Vereins</td>
				<td>467</td>
			</tr>
			<tr>
				<td><code>team-id</code></td>
				<td>ID des Teams</td>
				<td>429494</td>
			</tr>
			<tr>
				<td><code>season</code></td>
				<td>Startjahr der Saison</td>
				<td>2025</td>
			</tr>
			<tr>
				<td><code>league</code></td>
				<td>ID der Liga</td>
				<td>3</td>
			</tr>
			<tr>
				<td><code>game-class</code></td>
				<td>ID der Spielklasse</td>
				<td>21</td>
			</tr>
			<tr>
				<td><code>group</code></td>
				<td>Name der Gruppe</td>
				<td>Gruppe 1</td>
			</tr>
			<tr>
				<td><code>page-size</code></td>
				<td>Anzahl Spiele pro Seite</td>
				<td>5</td>
			</tr>
			<tr>
				<td><code>view</code></td>
				<td>Darstellungsart der Rangliste</td>
				<td>full</td>
			</tr>
			<tr>
				<td><code>mode</code></td>
				<td>Abfragemodus der Teamübersicht</td>
				<td>by_club</td>
			</tr>
		</tbody>
	</table>

	<h2>6. Häufig gestellte Fragen</h2>

	<h3>Kann ich mehrere Web Components auf einer Seite anzeigen?</h3>

	<p>
		Ja. Fügen Sie für jede gewünschte Web Component einen
		eigenen Shortcode-Block hinzu.
	</p>

	<h3>Muss ich die Saison jedes Jahr anpassen?</h3>

	<p>
		Nein. Lassen Sie das Attribut season weg und verwenden Sie
		die automatische Saisonwahl des Plugins.
	</p>

	<h3>Benötige ich einen API-Schlüssel?</h3>

	<p>
		Nein. Im Plugin muss kein API-Schlüssel hinterlegt werden.
		Die externen Dienste müssen jedoch für Ihre Webseite
		erreichbar und freigegeben sein.
	</p>

	<h3>Warum werden keine Daten angezeigt?</h3>

	<ul>
		<li>Überprüfen Sie die Vereins- oder Team-ID.</li>
		<li>Überprüfen Sie die ausgewählte Saison.</li>
		<li>Kontrollieren Sie die Schreibweise des Shortcodes.</li>
		<li>Öffnen Sie die veröffentlichte Seite ausserhalb des Editors.</li>
		<li>Leeren Sie gegebenenfalls den Webseiten- und Browser-Cache.</li>
		<li>Überprüfen Sie die Erreichbarkeit der swiss unihockey Dienste.</li>
	</ul>

	<h2>7. Weitere Informationen</h2>

	<p>
		<a href="https://www.swissunihockey.ch/de/administration/services/webmaster/"
		   target="_blank"
		   rel="noopener noreferrer">
			Weitere Informationen für Webmaster auf swissunihockey.ch
		</a>
	</p>

	<?php
}
