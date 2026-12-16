# SignalHouse

A ship is approaching a dark lighthouse. Solve a number sequence, decode a radio message and complete a flash pattern to reach the lamp. Each door gives the player a choice between risking points on an answer and buying a clue.

[Play on CODD](https://codd.cs.gsu.edu/~drathi1/Rathi_SignalHouse/)

## Setup

Use PHP 7.3 or newer with sessions. From the project folder, run `php -S 127.0.0.1:8080` and open http://127.0.0.1:8080/. The local server stores password hashes in `~/.signalhouse-accounts/`.

On CODD the game goes in `public_html/Rathi_SignalHouse/`. The account folder goes beside `public_html`, at `~/signalhouse-accounts/`. Give the PHP process access to read and create account files there. Another private directory can be selected with the server setting `SIGNALHOUSE_ACCOUNT_DIR`. For an existing installation, copy the original hash files into the private directory without replacing existing names. Older accounts remain readable from the original folder during the move.

## Play

Choose Create account, register with a unique game password and sign in. Start in the hall. Enter one answer per door or request a hint. Use Hall or Leaderboard to leave and resume a run. The clock keeps running. After the last door, open Leaderboard to compare runs or choose Play again. Signing out clears the session scores.

Each run starts at 1,000. A wrong guess costs 50 and a hint costs 100. Each second left in the first 180 seconds adds 10 points. There is no time limit. Faster runs win ties.

## Hint rule and tests

PHP uses the current room’s last hint and wrong answers. It picks the larger of the next hint number and the mistake count plus one, up to hint 3. A typo counts as a mistake even if the player knows the rule.

| CODD check | Observed result |
| --- | --- |
| Submit spaces in room 1 | The form showed an error and kept 1,000 points. |
| Request a clue before guessing | The tide chamber showed hint 1 at 900 points. |
| Guess fish in room 2, then ask | The radio room showed hint 2 at 750 points. |
| Guess short twice in room 3, then ask | The lantern room showed hint 3 at 550 points and removed the hint button. |

## References

The answer check adapts the [PHP Vault example](https://codd.cs.gsu.edu/~lhenry23/Web/Projects/Project2/v1/Project2-Topics.html). Session and logout handling follow the CSC 4370 PHP sessions and cookies labs. See the [development journal](docs/Development_Journal.md) for design decisions.
