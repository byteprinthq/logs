# Logs

Find out in a minute why a server does not run.

Made by [Zrzur](https://zrzur.com), part of [Bloxent](https://github.com/bloxent): extensions and a new look for Pterodactyl v2.

![The Logs page: what went wrong, above the log itself](art/page.webp)

## What you get

- A page on every server with all its logs and crash reports, found by itself, newest first, by day. `.gz` files open like the others.
- **What went wrong.** 138 rules know the usual problems of Minecraft with its loaders, proxies, Rust, ARK, Project Zomboid, Palworld, Satisfactory, Factorio,
  Terraria, FiveM, Node.js, Python, Java and .NET: port in use, out of memory, wrong Java, a plugin that is there twice or misses another one, EULA, broken world,
  no rights on a file, disk full and more. Each answer says what it is, what to do, and shows the line that proves it.
  When no rule fits, the page says so and shows the last errors instead of guessing.
- **How the server is**, in one honest sentence with its reasons: what was seen, since when, and what nobody knows. No invented score.
- **Repair by a press**, where the repair is certain and can be taken back. You see exactly what changes first, and a copy is kept for 30 days.
- The reason stands above the console as soon as the problem is written there.
- **Check any other log**: paste it, or pick a file from your computer or the server. It is looked at once and kept nowhere.
- Reading made for logs: colours by level, only problems, search with hits, repeated lines folded into one with a number, stack traces folded, new lines
  as they come, one press copies the log or what you picked (press a line, then another one with Shift).
- Large files are read in parts from the end. Tried with 300 MB: its end was on the page after about six seconds, on a busy test computer.
- **Share a log** with somebody who has no account: a link that ends when you say, or a file. Before that, addresses, passwords, keys, sessions, e-mail addresses and
  names of home folders are taken out, and you see exactly what others will see.

## Every feature in pictures

### See why the server does not run

The page looks at the newest log and says what is wrong, what to do, and which line proves it.

![What went wrong: the port is already in use, with the line that shows it](art/wrong.webp)

### Know how the server is

One sentence, and behind it what it rests on: which log, how many errors, a crash report, how the program ended. What could not be seen is said, too.

![The state of the server with what was seen](art/state.webp)

### Repair it

The button is there only where the repair is certain and you may do the same by hand in the panel. First you see exactly what will change.

![A repair: tabs in a settings file become spaces, line by line](art/repair.webp)

| What is wrong | What the button does |
|---|---|
| The server wants an address the machine does not have | empties `server-ip` in `server.properties` |
| A plugin is there twice | gives the file you pick another name, `.off`; nothing is deleted |
| Java is too old or too new | takes another image, only one the egg offers |
| A settings file of a plugin cannot be read because of tabs | makes them spaces, only if the file can be read afterwards and means the same |
| JSON with a comma after the last entry | takes the comma out, only if the file can be read afterwards |
| An option in `user_jvm_args.txt` that Java does not know | puts a `#` before it |
| A script with the line ends of Windows | gives it those of Linux |
| A script that may not be started | allows it |

For everything else there is advice only: a taken port, a full disk, a missing package, a mod for another version of the game. The licence of Minecraft (EULA) is
linked and explained, never accepted for you.

If anything changed since you saw the repair, nothing is written and the page says so. The last repairs stand below, with "Take back". If somebody changed the file
after the repair, taking back does not write over that either. While a backup is being made, or another of our extensions changes something on the server, the button
waits and says so.

![The list of repairs with "Take back"](art/repaired.webp)

### See the reason above the console

As soon as a known problem is written into the console, its reason stands above it.

![The console page with the reason and a link to the log](art/console.webp)

### Check any other log

Paste a log, or pick a file from your computer (also `.gz`) or from the server, up to 4 MB pasted. Nothing of it is kept.

![A pasted log and what is wrong in it](art/own.webp)

### Read every log

All logs and crash reports are listed by day. Lines are coloured by level, repeated lines become one with a number, and traces are folded.

![The list of log files beside the open log](art/read.webp)

A crash report opens the same way, with its own answer above it.

![A crash report: Java ran out of memory](art/crash.webp)

### Keep only the problems

"Only problems" leaves the warnings and errors.

![The log with only warnings and errors](art/only.webp)

### Search

Search marks every hit, and the arrows jump from one to the next.

![A search for "joined" with the hits marked](art/search.webp)

In a large file you can search the whole file, also the part that is not loaded.

![Lines found in the whole file, newest first](art/whole.webp)

### Copy a part

Press a line, then another one with Shift, and copy what is between them.

![Three lines picked, with "Copy selection" above](art/picked.webp)

### Share a log

You see the text as others will see it. Addresses and e-mail addresses are already taken out. You can take out more words and pick how long the link works.

![The share dialog with the cleaned text](art/share.webp)

![The link is ready to copy](art/link.webp)

The person with the link needs no account and sees the known problems above the log.

![The page a guest sees behind a shared link](art/guest.webp)

### Take a link back

The list of links shows who made each one and when it ends.

![The list of shared logs with "Withdraw"](art/links.webp)

### Nothing is forgotten at mclo.gs

Where sending to mclo.gs is switched on, administrators see every shared log that is over here but not yet deleted there, from all servers, also from deleted ones, with the reason and a way to try again.

![The admin page with logs that are still to be deleted at mclo.gs](art/open.webp)

### Set it up for the panel

The owner can add places for logs, set the largest file, write own rules and switch links off.

![The Logs settings in the admin area](art/admin.webp)

### In Arabic and on a phone

<img src="art/arabic.webp" width="66%" alt="The Logs page in Arabic, from right to left"> <img src="art/phone.webp" width="26%" alt="The Logs page on a phone">

Seven languages: English, Arabic, German, French, Spanish, Russian, Chinese. The entry in the panel's menu comes from the package and stays "Logs"
unless the extension Languages is installed.

## Install

You need Pterodactyl v2 with PHP 8.4.

**In the panel.** Download the `.pteroext` file of the [newest release](https://github.com/bloxent/logs/releases/latest). In the admin area open **Extensions**, press **Install**,
choose the file and tick **Enable after install**. For an update do the same with the newer file; the panel asks before it replaces the old one.

**With one press.** Our page [Bloxent](https://github.com/bloxent/bloxent#install) in the admin area lists all our extensions, installs and updates them, and goes back when
you do not like a version. You bring it into the panel once.

**With one line.** [blx](https://github.com/bloxent/bloxent) is our tool for the machine the panel runs on. It installs, updates and takes back:

    blx install https://github.com/bloxent/logs

The panel's scheduler (cron) has to run, as Pterodactyl asks for anyway: it deletes links whose time is over.

## Settings

Admin, Extensions, Logs.

| Setting | At first | What it does |
|---|---|---|
| More places for logs | none | One line per egg: `My game: data/logs/*.log, server.txt`. `*` as the name means all eggs. A place has to end like a log |
| Largest file | 1024 MB | Larger ones are not opened. Packed files are opened up to this size, too |
| Reason on the console | on | The note above the console when a rule fits |
| Repairs by a press | on | Off: only the advice is shown. What was repaired can still be taken back |
| Own rules | none | See below |
| Links for people without an account | on | Off: nobody can share, and links that exist rest until you switch it on again |
| Longest time of a link | 30 days | The person who shares picks up to this |
| Offer mclo.gs as well | **off** | See "What leaves your panel" |

### Own rules

A list in JSON. It is data, no code: `match` is a regular expression, and its named groups become values for the text.

    [{
      "id": "my-map",
      "level": "stop",
      "match": "cannot read map (?<name>\\S+)",
      "title": { "en": "The map :name is missing", "de": "Die Karte :name fehlt" },
      "do": "Upload it to the folder maps.",
      "test": ["cannot read map hills"]
    }]

`level` is `stop` (keeps the server from running), `problem` or `hint`. `title` and `do` are one text, or one per language. Each rule has to fit its own lines
in `test`, else the form says what is wrong and saves nothing. `has` may list words a line must hold, which makes slow patterns fast.
A `match` that never comes to an end on some lines, such as `(a+)+$`, is refused when you save. Whatever gets past that is stopped while checking: a rule may take one second,
all your rules together about four, the whole check twelve. The page names the rules it left out.

## With Plans

Plans can set, for each egg: how many links may work at once (0: no sharing by link), the longest a link lasts, and whether sending to mclo.gs is offered. It can also switch repairs off. The stricter of the plan and the settings here counts. Links that exist keep working when a limit is lowered, and can still be taken back while the page is open. Where Logs is closed for a server, its links keep working until they end; to take one back earlier the page has to be opened again.

## Rights

| Right | Allows |
|---|---|
| the panel's `file.read` and `file.read-content` | find, read, search and check logs |
| the panel's `websocket.connect` | read the last lines of the console as well |
| `file.update` as well | repairs that change, rename or allow a file, and taking them back |
| `startup.docker-image` | the repair that takes another image, and taking it back |
| `ext.logs.share` | share logs, see the server's links and withdraw them. Only together with `file.read` and `file.read-content`: without them the page and all of this stay closed |

The owner of a server and administrators may do everything. Only files that fit a place for logs can be opened here; "Check another log" also looks into any other text file the person may read in the file manager. Files an egg hides stay hidden.
Opening a log is written into the activity log like opening a file (once in 15 minutes per person and file), and so are sharing, withdrawing, repairs and taking them back.

## When a link ends

- When its time is over, or when somebody withdraws it.
- When the person who made it may no longer share logs of this server, is no longer one of its people, or has no account any more. That is for good: getting the right back
  does not bring the link back.
- While the server is suspended, its links show nothing. When the suspension ends they work again, if their time is not over.
- While "Links for people without an account" is off, the same.

## How it works

The places are in `data/places.json`, the rules in `data/rules.json`, their texts in `resources/lang`. Every rule carries a line it must recognise, and the tests make
sure that no other rule answers to it. Only the last run in a log counts: what was wrong before the newest start line is over.

A link has 43 random characters. The panel keeps a hash of it to find the log, and the link itself encrypted, so that it can be copied again. Its page has
no scripts, sets no cookies, loads nothing from elsewhere and asks search engines to stay away. The text is stored when you share: later lines do not get out.

The page of the console listens to the connection it has anyway and compares each line with the rules in the browser: 100,000 lines take about 0.2 seconds. It asks
the panel only when a rule fits, at most every 15 seconds, and once when the server is off as the page opens. Other pages load and ask nothing.

A repair is sealed by the panel when it is shown: only this person can press exactly this, on this server, within an hour. The copy is encrypted in the database.

## Tried

On real programs: Paper 26.4.1 and 1.20.6 on Java 17, 21 and 25, Fabric for 1.21.1 with mods for other versions, Node.js, Python and shells made to fail. The repair of the
image was pressed on a real Paper 26.4.1 that did not start on Java 21; on Java 25 it started, up to the question about the licence.

**Not tried**: a Minecraft server after its licence was accepted, so faults of worlds, of plugins while loading and of a running game come from published texts, not from
runs of our own. The same goes for Rust, ARK, Project Zomboid, Palworld, Satisfactory, Factorio, Terraria and FiveM: no such server was started for this.

## Limits

- What players write is left out: chat of Minecraft, Rust, ARK, FiveM and games on Valve's engine, their commands, and lines about somebody joining. A chat plugin with a
  form of its own may still get past that and name a problem that is not there. A repair is offered only when the files say the same, and never leads outside the server.
- Repairs change text files up to 512 KB. A console line of more than 2000 signs is compared only in its first 2000.
- Cleaning knows the usual shapes of secrets and the passwords the panel knows for this server. A secret in a shape nobody knows stays in. Names of players stay, too.
  IP addresses are also found when somebody wrote them as `1[.]2[.]3[.]4`, in a link or with digits of other scripts, but four numbers with commas or one long number only
  where the word address or IP stands before them. E-mail addresses, IP addresses and what stands after words such as password, token or key are taken out by their look, so now and then something harmless goes, too.
  **Look through the preview**, and take out more words there if you need to.
- Wings can only send a file from its start. For the end of a 300 MB log the node sends all of it to the panel, which keeps only the part you see. So
  new lines of files above 32 MB are looked for every 15 seconds or more seldom, and one person reads one such file at a time.
- Known problems in large files are looked for in the first 512 KB and the last 2 MB. "Search the whole file" goes through all of it, for up to 45 seconds.
- A line longer than 4000 signs is shown from its beginning, with the number of signs left out. That goes for a file that is one line of 50 MB as well.
- Signs that turn the direction of a text are shown as `[U+202E]`, other signs nobody sees are left out.
- Links to other files (symbolic links) are not listed: the node does not open them.
- A shared log holds at most the last 2 MB. Its page draws the last 10,000 lines, "Plain text" has them all.
- The browser keeps 8 MB of a file. Scroll further and the other end is let go.
- The rules were made from public sources and known messages and tried on the lines in `data/rules.json`, not on every version of every game.

## What leaves your panel

Nothing, as long as mclo.gs is off. The extension talks to your own nodes only.

If you switch mclo.gs on, people with the right to share may choose it for a log. After a question that says so, the cleaned text goes from your panel to
`api.mclo.gs`, a service of others, and stays there until nobody has looked at it for 90 days, or until you withdraw it in the list of links.
mclo.gs gives a key with each log, and only with it can the log be deleted there. If no key comes, or no answer at all, the page says plainly that the log cannot be taken back.
When a log ends here, the panel asks mclo.gs to delete it, and keeps the key, encrypted, until it is gone there. Until then the list of links says that this is still to come. The key outlives the server, the
account and the extension. A log that is refused is asked for again after an hour, two, four, and at last once a day; a pause mclo.gs asks for is kept.
Only after 20 refusals over at least 30 days, or 180 days without any useful answer, does the panel stop asking by itself. Then the person who shared it and the administrators get a mail with the address, it stands in the log of the
panel, and the key still stays for a try by hand. Administrators see all open ones, with the reason, on the page Logs in the admin area. A suspended server does not hide what lies at mclo.gs.

## Remove it

    blx remove logs

Files of servers stay as they are; what was repaired stays repaired, but can no longer be taken back. Links stop working at once. The tables `logsx_shares` and
`logsx_repairs` stay in the database, as with every extension of the panel; `DROP TABLE logsx_shares, logsx_repairs;` and
`DELETE FROM migrations WHERE migration LIKE '%create_logsx_shares_table' OR migration LIKE '%create_logsx_repairs_table';` remove them. As long as logs lie at mclo.gs, the first try to remove the extension says how many
and stops; the second within 15 minutes goes through. Their keys are in the table `logsx_sent`. It stays as well, and is used again when you install the extension again. Drop it, and those logs can no longer be deleted from here.

## Build it yourself

    blx dev

Tests: `node tests/log.test.mjs`, which also tries every rule in the browser's way. `tests/unit.php` and `tests/panel.php` run inside a test panel, their first lines say how; the second one makes a server of its own on
a real node and deletes it again. `python tests/write.py <folder> 300` writes logs to try, one of them with 300 MB.

## Made by Zrzur

This is part of [Bloxent](https://github.com/bloxent), a volunteer project by [Zrzur](https://zrzur.com), the open-source group chat for friends and communities.
Questions and wishes: the issues here, or the [Zrzur server](https://zrzur.cc/zrzur).

## Licence

[PolyForm Perimeter 1.0.0](LICENSE). Copyright (c) 2026 [Zrzur](https://zrzur.com). In plain words (the licence itself is what counts):

- You may use it for free, also on a panel you earn money with.
- You may read the code, change it for yourself, and send changes back.
- You may not sell it, sell a changed version, or offer something in its place, not even for free.
- The notice with our name stays in every copy.
- Parts that came from others keep their own licence. They are named in the file.

The source is open to read; it is not "open source" in the sense of the Open Source Initiative, because of the third point.

The line "Bloxent by Zrzur" has to stay visible. Where it is removed or hidden, the extensions of Bloxent stop until it is back. The panel, its servers and its files are not touched, and nothing is sent to us. Other changes to the code are allowed as the license says.
