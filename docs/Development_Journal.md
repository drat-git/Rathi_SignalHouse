# SignalHouse development journal

## Keeping accounts separate from game state

The hashes need to survive sign-out. The score list belongs to the current visit. Registration opens a new file with mode x using a lowercase username, so a second spelling cannot replace an existing hash. The login page verifies that hash and starts an empty score list. The session setup and sign-out steps follow the CSC 4370 PHP sessions and cookies labs.

## Checking a door

The [PHP Vault example](https://codd.cs.gsu.edu/~lhenry23/Web/Projects/Project2/v1/Project2-Topics.html) trims the answer and compares it to the current solution. One room page can handle all three doors because the array supplies the question, answer and hints. A blank answer stops before scoring. The current room has separate counts for wrong guesses and hints.

## Recording one result

The final answer saves the score before PHP redirects. The results page only reads it. Reloading that page left one leaderboard row. A second escape added another row above it because it earned more points.

## Password length fix

The check in 81c9b73 treated bytes as characters. Three anchor symbols took nine bytes and passed the old minimum. Commit 92a27fc checks eight characters with a Unicode pattern and limits the total to 72 bytes. The PHP check rejected three anchors and 73 ASCII characters and accepted eight anchors.

## Hosted check

A private Chromium session on CODD followed the forms through two escapes. Returning from the leaderboard kept the radio hint. At 375 pixels the last clue and answer button fit without sideways scrolling. The sign-in page starts a new anonymous session after logout. Checking that the session ID changed and the hall was protected confirmed that sign-out worked.

## Keeping returning accounts

The original CODD setup kept account hashes in the host’s temporary directory. The revised account lookup uses a persistent private folder and recognizes old files during migration. A returning player keeps the same username and password when the hash is copied. Scores still belong to the current session.
