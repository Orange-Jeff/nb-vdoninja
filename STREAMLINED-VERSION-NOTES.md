# NB-Ninja Stream - Streamlined Edition

## Version 2.0.0 - Complete Rebuild (2025-10-22)

### What Changed?

**BEFORE (v1.24):** Bloated plugin with 10+ shortcodes, complex multi-stream features, game show controls, call lines, room pickers, etc. Over 2600 lines of code.

**NOW (v2.0):** Clean, focused plugin with ONE shortcode. ~500 lines of code. All game show features removed (saved for future when you're ready).

---

## The ONE Shortcode

### `[nb_ninja_stream]`

That's it. That's the whole plugin.

**Basic Usage:**
```
[nb_ninja_stream]
```
Uses your settings from Settings → NB-Ninja Stream

**Infinite Rooms:**
```
[nb_ninja_stream room="GuestRoom"]
[nb_ninja_stream room="BackstageRoom"]
[nb_ninja_stream room="AnyNameYouWant"]
```
Each room name = isolated streaming space. Zero bandwidth until watched!

**Solo/Group Control:**
```
[nb_ninja_stream solo]          ← Show only one stream
[nb_ninja_stream group]         ← Show everyone in room
[nb_ninja_stream room="Guest1" solo]  ← Combine parameters
```

---

## Features

### ✅ What's Included
- **Simple settings page** - Room name, view ID, additional parameters, loading image
- **Beautiful orange-themed help** - Complete documentation with examples
- **Room override capability** - Infinite isolated rooms via `room=""` parameter
- **Solo/group shortcuts** - Quick parameter control
- **Clean, readable code** - Easy to maintain and understand

### ❌ What's Removed (Saved for Future)
- `[nb_vdoninja]` - Full featured shortcode
- `[nb_vdoninja_simple]` - Simple embed
- `[nb_webcam]` - 24/7 webcam display
- `[nb_multi_stream]` - Multi-stream grid
- `[nb_guest_join]` - Guest join button
- `[nb_call_line]` - Call line interface
- `[nb_room_picker]` - Multiple room buttons
- `[nb_game_control]` - Game show controls
- Complex admin UI with multiple tabs
- NetBound Tools menu integration
- URL parser functionality
- Advanced settings page
- Interactive shortcode builders

**All removed features are in the original file if you need them later!**

---

## File Structure

```
vdoninja-shortcodes/
├── vdoninja-shortcodes.php              ← Original complex version (KEEP THIS!)
└── vdoninja-shortcodes-streamlined.php  ← New simplified version (USE THIS!)
```

### To Use the Streamlined Version:

1. **Deactivate** the old "NB-VDONinja Stream" plugin in WordPress
2. **Activate** the new "NB-Ninja Stream (Streamlined Edition)" plugin
3. **Go to Settings → NB-Ninja Stream** to configure
4. **Use `[nb_ninja_stream]`** in your posts/pages

---

## Settings Location

**WordPress Admin:** Settings → NB-Ninja Stream

### Fields:
1. **Room Name** - Your VDO.Ninja room name (e.g., "Orange_Shirt_Blogs")
2. **Stream View ID** - Your unique view ID (e.g., "mbT2JeK")
3. **Additional Parameters** - Extra VDO.Ninja params (e.g., "autoplay&notify&beep")
4. **Loading Background Image** - Optional image URL to show while stream loads

---

## Help Documentation

Included in plugin! Click "📚 View Complete Help & Examples" button on settings page.

**Help covers:**
- Quick start (3 steps)
- Advanced features (infinite rooms, solo/group)
- Common VDO.Ninja parameters
- Real-world examples
- Understanding your workflow (VDO.Ninja vs WordPress roles)
- Troubleshooting

---

## Why This is Awesome

### 🚀 For You (The User)
- **Simple** - One shortcode to learn
- **Flexible** - Infinite rooms via room override
- **Powerful** - Full VDO.Ninja feature set via parameters
- **Clean** - No confusing options or complexity

### 🎯 For Your Workflow
- **WordPress = Display Only** - It just shows the stream
- **VDO.Ninja = Control Room** - You control everything there
- **P2P Magic** - Zero bandwidth until viewers watch
- **SaaS Potential** - Could run entire streaming platform!

### 🛠️ For Maintenance
- **Readable code** - Easy to understand and modify
- **Fewer lines** - 500 vs 2600 lines
- **Focused purpose** - Does one thing really well
- **No abandoned features** - Everything included is actually used

---

## Real-World Example

**Your Setup:**
- Page 1: "Watch Live" → `[nb_ninja_stream]`
- Page 2: "Backstage Guest" → `[nb_ninja_stream room="BackstageGuest"]`
- Page 3: "Game Room" → `[nb_ninja_stream room="GameRoom" solo]`

**Each page displays a different isolated stream. Zero bandwidth until someone watches. Infinite scalability!**

---

## Future Plans

When you're ready for game shows:
1. Copy features from original `vdoninja-shortcodes.php`
2. Create separate plugin "NB-Game-Show-Controls" or similar
3. Keep streaming plugin focused and clean

**Separation of concerns = better code!**

---

## Version History

**v2.0.0 (2025-10-22)** - Complete streamline! ONE shortcode, orange-themed help, infinite rooms
**v1.24.0 (2025-10-22)** - Last complex version with all game show features

---

## Questions?

Check the built-in help documentation (Settings → NB-Ninja Stream → View Complete Help).

Or review the VDO.Ninja docs: https://docs.vdo.ninja/

---

**Made simple by OrangeJeff & Gemini** 🎥✨
