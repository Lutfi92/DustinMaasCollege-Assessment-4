# AI-Assisted Development Assessment

## Gebruikte AI-tools

- **Claude:** voornamelijk gebruikt voor het schrijven van code
- **ChatGPT:** soms gebruikt om Claude-prompts te verbeteren en betere resultaten te krijgen

---

## Samenvatting van Belangrijkste Bevindingen

AI-ondersteuning heeft de ontwikkeling aanzienlijk versneld en de algehele structuur verbeterd, maar bracht ook risico’s met zich mee die handmatige tussenkomst vereisten.

Belangrijke bevindingen zijn onder andere:

- AI genereerde goed gestructureerde Laravel-code met:
  - Duidelijke scheiding van verantwoordelijkheden
  - Gebruik van een Service layer
  - DTO’s voor veiligere data-afhandeling
  - Verbeterde leesbaarheid en minder code-duplicatie

- Echter, deed de AI ook:
  - Gebruiken van verouderde package-API’s (Intervention Image), wat runtime-fouten veroorzaakte
  - Optimaliseren voor performance zonder rekening te houden met security-implicaties
  - Belangrijke rate-limiting beveiligingen missen
  - Stellen van onveilige caching van privé-resources
  - In eerste instantie geen faalscenario’s in tests dekken

Meerdere van deze problemen werden pas ontdekt tijdens handmatige code-review en geautomatiseerd testen, en niet tijdens het genereren van de code.

---

## Algemene Conclusie over AI-ondersteunde Ontwikkeling

AI is een effectieve versneller in het ontwikkelproces, maar geen betrouwbare beslisser. In dit project werkte AI het beste als:

- Code-assistent
- Hulpmiddel voor refactoring
- Generator van testcases

AI faalde wanneer:

- Security-kritische beslissingen zonder review werden geaccepteerd
- Package-versies en framework context werden aangenomen in plaats van gecontroleerd
- Gegenereerde tests werden vertrouwd zonder validatie van de testdekking

---

## Geleerde Best Practices

Uit dit project kwamen de volgende best practices naar voren:

- Vertrouw AI-output nooit blind, vooral niet bij:
  - Autorisatie Logica
  - Bestands¬toegang
  - Caching
  - Security headers
- Controleer altijd package-versies
  - AI kan code genereren voor verouderde API’s
- AI-gegenereerde tests zijn een startpunt, geen garantie

- Automated testing is essential
  - Veel door AI geïntroduceerde problemen kwamen pas aan het licht na het uitvoeren van tests

AI is het meest waardevol wanneer het wordt gebruikt als assistent, niet als eindverantwoordelijke.
