# Prompt Log – AI-ondersteunde Ontwikkeling

Dit document bevat alle prompts die tijdens de opdracht zijn gebruikt, inclusief doelen, resultaten en reflecties.

---

## Prompt 1 – Initiële Feature Generatie

**AI Tool:** Claude

**Doel:** Een basisfunctie genereren voor het uploaden van bestanden met beeldverwerking in Laravel 12, volgens het MVC-patroon en best practices.

**Gebruikte Prompt:** Generate a simple file upload feature with image processing.
Requirements:

- Laravel 12
- MVC architecture
- Use Form Request for validation
- Image upload (jpg, png only)
- Max file size 2MB
- Resize image to max width 1200px
- Store files using Laravel Storage
- Save file path, original name, and size in database according to user id
- Use a service class for image processing
- Simple Tailwind CSS upload form

**Resultaat:** De AI genereerde een functioneel uploadsysteem inclusief controller, form request, service class, migratie, model en Blade view. Daarnaast werden de benodigde packages geïnstalleerd, zoals intervention/image, voor het bewerken en verwerken van afbeeldingen.

**Reflectie:** De initiële output was functioneel, maar miste een strikte autorisatie-policy.

---

## Prompt 2 – Laravel Security Review

**AI Tool:** Claude

**Doel:** Het verbeteren van het security model en de toegangscontrole, en het beschermen van bestanden tegen ongeautoriseerde toegang.

**Gebruikte Prompt:** My application currently allows authenticated users to upload images and view them using public storage paths. I want to significantly enhance the security model and access control.
Design and Explain a secure solution that:

- Ensures that only the user who uploaded an image can access, view, or delete it
- Prevents direct public access to uploaded files (no public URLs)
- Stores uploaded files in a private, non-public directory
- Uses Laravel best practices (policies, authorization, storage disks, controllers)
- Protects against common vulnerabilities such as:
- IDOR (Insecure Direct Object References)
- Unauthorized file access
- MIME type spoofing
- Path traversal

**Resultaat:** De AI stelde een hoog beveiligingsniveau voor door het gebruik van UUID-gebaseerde routes, Laravel policies voor elke actie, Private storage, MIME-validatie en Path validation checks.

**Reflectie:** Security-gerelateerde prompts waren vooral effectief wanneer ze specifiek waren. Bestandsuploads zijn een veelvoorkomend risicogebied waarbij AI-output altijd kritisch beoordeeld moet worden.

---

## Prompt 3 – Laravel Best Practices Review

**AI Tool:** Claude

**Doel:** Controleren of de gegenereerde Laravel-code voldoet aan gangbare best practices en het aanwijzen van verbeterpunten.

**Gebruikte Prompt:** review the generated Laravel code and check if it follows common Laravel best practices.
Focus on:

- Code structure and readability
- Database queries (possible N+1 issues or unnecessary queries)
- Simple performance or caching considerations
  Explain why an improvement would be beneficial

List any potential issues or improvements you notice and briefly explain why they matter

**Resultaat:** De AI verbeterde de eerder gegenereerde Laravel-code met de focus op performance, data integriteit en code kwaliteit.
Hoog Prioritaire verbeteringen richtten zich op performance en betrouwbaarheid, zoals het toevoegen van caching voor file-responses en het wrappen van uploads in database-transacties.
Medium Prioritaire verbeteringen verhoogden de onderhoudbaarheid door code-duplicatie te verminderen, hard-coded waarden te verplaatsen naar configuratiebestanden en storage-checks te vereenvoudigen.
Laag Prioritaire verbeteringen richtten zich op leesbaarheid en structuur, zoals duidelijkere autorisatie-afhandeling, betere foutafhandeling en kleine model-verbeteringen.
Na refactoring werd de upload-overzichtspagina aanzienlijk sneller en werd de codebase overzichtelijker en beter onderhoudbaar, terwijl alle bestaande beveiligingsmaatregelen intact bleven.

**Reflectie:** Deze fase liet zien hoeveel impact goed gestructureerde prompts kunnen hebben op de kwaliteit van AI-gegenereerde code. Door het verfijnen van de prompt en het duidelijk definiëren van de doelen, kon de AI performance, structuur en onderhoudbaarheid verbeteren zonder handmatige code wijzigingen. Tegelijkertijd blijft het belangrijk om de gegenereerde output te reviewen om de wijzigingen te begrijpen en te controleren of ze aansluiten bij Laravel best practices. Over het geheel genomen bevestigde deze fase dat de kwaliteit van prompts direct invloed heeft op AI-output en dat AI een krachtig hulpmiddel kan zijn voor optimalisatie en refactoring wanneer het gecontroleerd en doelgericht wordt ingezet.

---

## Prompt 4 – UI Verbeteren

**AI Tool:** Claude

**Doel:** Het verbeteren van navigatie-consistentie en gebruikerservaring door de upload-pagina te integreren in de hoofd layout en de image-upload interface te verbeteren.

**Gebruikte Prompt:**

- Add a new Uploads link to the navigation section in resources/views/layouts/app.blade.php, The link should point to the route named "uploads.index".
- Update resources/views/uploads/index.blade.php to extend and use the same layouts.app layout.
- Improve the image upload user interface by adding a simple upload progress bar using JavaScript.

**Resultaat:** De AI paste de hoofd layout aan door een navigatie link naar de uploads-pagina toe te voegen en refactorde de uploads-view zodat deze de gedeelde layout gebruikte voor consistente styling. Het uploadformulier werd uitgebreid met een voortgangsbalk, wat gebruikers betere feedback geeft tijdens het uploaden van bestanden. Deze wijzigingen verbeterden de gebruiksvriendelijkheid zonder onnodige complexiteit toe te voegen.

**Reflectie:** Deze stap liet zien hoe duidelijke en goed afgebakende prompts de AI helpen om nuttige en onderhoudbare UI-verbeteringen te genereren. Door te focussen op hergebruik van bestaande layouts en eenvoudige verbeteringen, werd de consistentie en gebruikerservaring verbeterd zonder het project onnodig complex te maken. Het toonde ook aan hoe belangrijk het is om de UI-logica overzichtelijk te houden en af te stemmen op de bestaande projectstructuur.

---

## Prompt 5 – Tests Aanmaken

**AI Tool:** Claude

**Doel:** Geautomatiseerde tests creëren voor de image-upload functionaliteit om betrouwbaarheid en correct gedrag te waarborgen.

**Gebruikte Prompt:**
Create automated tests for the image upload functionality covers:

- Successful image upload
- Validation failures
- Authorization failures
- Proper database record creation on success
- Correct error responses on failure
  Briefly explain what each test verifies

**Resultaat:** De AI genereerde tests die succesvolle uploads verifiëren, veelvoorkomende foutscenario’s afhandelen en correct databasegedrag bevestigen. Deze tests zorgen ervoor dat de uploadfunctie betrouwbaar blijft en zich correct gedraagt onder verschillende omstandigheden.

**Reflectie:** Deze stap toonde aan dat AI effectief kan worden ingezet om betekenisvolle tests te genereren wanneer de vereisten duidelijk zijn. Geautomatiseerd testen verhoogt het vertrouwen in de code en maakt toekomstige wijzigingen veiliger. Duidelijke prompts hielpen de AI zich te richten op realistische scenario’s in plaats van alleen het happy path. Tijdens het testen traden enkele fouten op omdat de AI het gebruik van het intervention/image-package voorstelde zonder rekening te houden met de exacte package-versie. De gegenereerde code gebruikte een oudere API terwijl de geïnstalleerde package een nieuwere versie had. Dit benadrukte dat AI moeite kan hebben met zeer recente package-wijzigingen, waardoor het belangrijk blijft om versies te controleren en de officiële documentatie te raadplegen.
