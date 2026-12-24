"""Writes realistic logs to try the extension with: python write.py <folder> [megabytes of the large one].
Names, addresses and secrets in them are made up; the addresses are from ranges reserved for examples."""
import gzip
import os
import random
import sys
from datetime import datetime, timedelta

root = sys.argv[1] if len(sys.argv) > 1 else "logs-to-try"
large = int(sys.argv[2]) if len(sys.argv) > 2 else 0
dice = random.Random(7)
NAMES = ["Steve", "Alex", "Mira_2009", "xX_Leon_Xx", "Nordwind", "Ömer", "PixelFox"]
now = datetime.now().replace(microsecond=0)


def address():
    return f"{dice.choice(['203.0.113', '198.51.100', '192.0.2'])}.{dice.randint(1, 254)}"


def save(path, text, days=0):
    path = os.path.join(root, path)
    os.makedirs(os.path.dirname(path) or ".", exist_ok=True)
    data = text.encode() if isinstance(text, str) else text
    with (gzip.open if path.endswith(".gz") else open)(path, "wb") as file:
        file.write(data)
    at = (now - timedelta(days=days)).timestamp()
    os.utime(path, (at, at))


def minecraft(start, count, crash=None):
    """A Paper server with players, warnings that repeat, a plugin that fails, and an end of one's choice."""
    at = start
    out = []

    def say(text, level="INFO", thread="Server thread", seconds=0):
        nonlocal at
        at += timedelta(seconds=seconds)
        out.append(f"[{at:%H:%M:%S}] [{thread}/{level}]: {text}")

    say("Starting minecraft server version 26.4.1")
    say("Loading properties")
    say("Default game type: SURVIVAL")
    say("Starting Minecraft server on *:25565", seconds=1)
    for plugin in ("LuckPerms v5.5.9", "EssentialsX v2.22.0", "WorldEdit v7.4.0"):
        say(f"[{plugin.split()[0]}] Loading server plugin {plugin}")
    if crash == "plugin":
        say("Error occurred while enabling ShopKeeper v3.1.0 (Is it up to date?)", "ERROR")
        out.append("java.lang.NullPointerException: Cannot invoke \"org.bukkit.World.getName()\" because \"world\" is null")
        out.extend(f"\tat com.example.shopkeeper.{name}(ShopKeeper.java:{line}) ~[ShopKeeper-3.1.0.jar:?]" for name, line in [("Loader.load", 88), ("Main.onEnable", 41)])
        out.extend(f"\tat org.bukkit.plugin.java.JavaPlugin.{name}(JavaPlugin.java:{line})" for name, line in [("setEnabled", 288), ("enable", 190), ("run", 77), ("start", 12)])
        out.append("Caused by: java.io.FileNotFoundException: plugins/ShopKeeper/config.yml (No such file or directory)")
        out.extend(["\tat java.base/java.io.FileInputStream.open0(Native Method)", "\t... 6 more"])
    if crash == "port":
        say("**** FAILED TO BIND TO PORT!", "WARN")
        say("The exception was: io.netty.channel.unix.Errors$NativeIoException: bind(..) failed: Address already in use", "WARN")
        say("Perhaps a server is already running on that port?", "WARN")
        return "\n".join(out) + "\n"
    say("Preparing level \"world\"", seconds=2)
    say("Done (6.214s)! For help, type \"help\"", seconds=4)
    say("RCON running on 0.0.0.0:25575")
    for _ in range(count):
        name = dice.choice(NAMES)
        kind = dice.random()
        if kind < 0.3:
            say(f"{name}[/{address()}:{dice.randint(20000, 65000)}] logged in with entity id {dice.randint(100, 9999)} at ([world]{dice.uniform(-500, 500):.2f}, 64.0, {dice.uniform(-500, 500):.2f})", seconds=dice.randint(1, 90))
        elif kind < 0.7:
            say(f"<{name}> {dice.choice(['hello', 'who has iron?', 'come to the castle', 'brb', 'الخادم ممتاز', 'wo bist du?'])}", thread="Async Chat Thread - #3", seconds=dice.randint(1, 40))
        elif kind < 0.8:
            for _ in range(dice.randint(2, 6)):
                say("Can't keep up! Is the server overloaded? Running 2210ms or 44 ticks behind", "WARN", seconds=16)
        elif kind < 0.9:
            say(f"{name} issued server command: /home base", seconds=dice.randint(1, 60))
        else:
            say(f"{name} left the game", seconds=dice.randint(1, 60))
    say(f"[AuthBridge] connected with token=ak_{dice.getrandbits(96):024x} as mira@example.org")
    if crash == "memory":
        say("Encountered an unexpected exception", "ERROR")
        out.append("java.lang.OutOfMemoryError: Java heap space")
        out.extend(f"\tat net.minecraft.world.level.chunk.Chunk{n}.load(Chunk{n}.java:{40 + n})" for n in range(24))
        say("This crash report has been saved to: /home/container/crash-reports/crash-" + f"{at:%Y-%m-%d_%H.%M.%S}-server.txt", "ERROR")
    else:
        say("Stopping the server", seconds=5)
    return "\n".join(out) + "\n"


def report():
    return "---- Minecraft Crash Report ----\n// Well, that was not planned.\n\n" + f"Time: {now:%Y-%m-%d %H:%M:%S}\nDescription: Exception in server tick loop\n\njava.lang.OutOfMemoryError: Java heap space\n" + "".join(f"\tat net.minecraft.server.Main{n}.run(Main{n}.java:{n})\n" for n in range(30)) + "\n-- System Details --\nDetails:\n\tMinecraft Version: 26.4.1\n\tMemory: 12345678 bytes (11 MiB) / 1073741824 bytes (1024 MiB)\n"


day = lambda days: (now - timedelta(days=days)).replace(hour=9)
save("logs/latest.log", minecraft(day(0), 260, "memory"))
save("crash-reports/crash-" + f"{now:%Y-%m-%d_%H.%M.%S}-server.txt", report())
save(f"logs/{day(0):%Y-%m-%d}-1.log.gz", minecraft(day(0), 80, "plugin"), 0.2)
save(f"logs/{day(1):%Y-%m-%d}-2.log.gz", minecraft(day(1), 0, "port"), 1)
save(f"logs/{day(1):%Y-%m-%d}-1.log.gz", minecraft(day(1), 900), 1.1)
for days in range(2, 12):
    save(f"logs/{day(days):%Y-%m-%d}-1.log.gz", minecraft(day(days), 120), days)
# Rust with uMod
save("oxide/logs/oxide.compiler_" + f"{now:%Y-%m-%d}.txt", "".join(f"[{now:%Y-%m-%d %H:%M:%S}] [Error] {line}\n" for line in ["Error while compiling: Kits.cs(12,23): error CS0246: The type or namespace name 'ImageLibrary' could not be found"]), 3)
# Source
save(f"csgo/logs/L{now:%m%d}000.log", "".join(f"L {now:%m/%d/%Y} - {now:%H:%M:%S}: {line}\n" for line in ['Log file started (file "logs/L.log")', f'"{NAMES[1]}<2><[U:1:1234]><>" connected, address "{address()}:27005"', 'server cvar "sv_password" = "summer2026"']), 4)
# FiveM
save("txData/default/logs/fxserver.log", "[    c-scripting-core] Creating script environments for mapmanager\n[      script:mapmanager] SCRIPT ERROR: @mapmanager/server.lua:12: attempt to index a nil value (global 'maps')\n[      script:mapmanager] > handler (@mapmanager/server.lua:12)\n", 5)
if large:
    piece = minecraft(day(0), 20000).encode()
    path = os.path.join(root, "logs/huge.log")
    with open(path, "wb") as file:
        size = 0
        while size < large * 1024 * 1024:
            size += file.write(piece)
        file.write(b"[23:59:58] [Server thread/ERROR]: This is the very last line of a very large file\n")
    os.utime(path, (now.timestamp() - 40 * 86400,) * 2)
