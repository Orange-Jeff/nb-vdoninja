# VDO.Ninja Plugin - Your Questions Answered

## 📋 Quick Reference Guide

### What is the **Room Name**?
- **What it is:** A unique identifier YOU create when setting up a VDO.Ninja room
- **Where you get it:** When you go to vdo.ninja and create a room, you type in whatever name you want (like "OrangeShirtBlogs_webcam2025")
- **What it does:** Acts like a private channel - only people who know this exact name can join your room
- **Case sensitive:** Yes! "MyRoom" and "myroom" are different
- **Related to VDO settings:** YES - this is the core connection between your WordPress site and VDO.Ninja

### What is the **Stream View ID**?
- **What it is:** A unique code VDO.Ninja assigns to YOUR camera/stream when you start broadcasting
- **Where you get it:** After you start streaming on VDO.Ninja, look at the URL - you'll see something like `&view=PNqVVuP` - that's your View ID
- **What it does:** Lets viewers watch YOUR specific stream (not just join the room)
- **Example:** If you have 3 people in a room, each has their own view ID

### What is the **Border**?
- **What it is:** The colored frame around the video player
- **Purely visual:** Yes, just for looks - makes your stream stand out on your webpage
- **Default:** Black (#000000)

### What is the **Background Image**?
- **What it is:** An image that displays WHILE the stream is loading
- **Why use it:** Visitors see this for a few seconds before your live video appears
- **Like a:** "Please wait, loading..." screen
- **Optional:** You don't have to set one

### What is **Full vs Basic**?
- **[nb_vdoninja]** = FULL FEATURED
  - For webmasters who want control
  - Can customize: border color, width, view ID, room, background image, etc.
  - Example: `[nb_vdoninja room="MyRoom" border_color="#ff0000" width="800"]`

- **[nb_vdoninja_simple]** = BASIC
  - For content creators who just want it to work
  - Uses all your default settings from the Settings page
  - Only parameter: room name
  - Example: `[nb_vdoninja_simple room="MyRoom"]`

### Do Guests Need to Configure VDO.Ninja?
**NO!** That's the beauty of `[nb_guest_join]`:
- Visitors click a button on YOUR WordPress page
- They allow camera/mic permissions in their browser
- They instantly become a live stream
- NO configuration needed on VDO.Ninja's site
- You can view their stream in your VDO.Ninja control room

### Can Guests Stream Themselves?
**YES!** With `[nb_guest_join]`:
- Guests can share their webcam and/or microphone
- They become active participants (not just viewers)
- Perfect for: contestants, speakers, guests, interactive participants
- You control the room, they just click and go

### Why is Room Name Requested Multiple Times?
Good catch! Here's why:
1. **Default Settings tab:** Fallback for basic shortcodes
2. **24/7 Webcam tab:** Your personal webcam might use a different room than your general default
3. **Guest Join tab:** You might want guests in a separate room from your main broadcast

**Best practice:** Use the same room name everywhere unless you have a specific reason to separate them.

## 🆕 New Feature: URL Parser

The new **URL Parser** tab solves this problem:
1. Go to VDO.Ninja and set up your room/stream
2. Copy the entire URL from the control room page
3. Paste it into the URL Parser tab
4. Click "Parse"
5. The plugin automatically extracts all parameters and builds your shortcode!

No more guessing - just paste and generate.

## 📊 Visitor Logging

**Current status:** VDO.Ninja doesn't expose visitor data to plugins like this.

**Options for tracking:**
1. Use VDO.Ninja's own analytics (if available)
2. Add Google Analytics or similar to your WordPress site
3. Custom development would be needed to track shortcode views (would require a database table and tracking code)

**Would you like me to add visitor logging as a future feature?** It would require:
- Database table to store views
- Timestamp tracking
- Daily/weekly reports page
- Privacy compliance considerations

---

## 🎯 Quick Start Guide

1. **Go to Settings tab first**
2. **Fill in "Default Settings":**
   - Room Name: Whatever you named your VDO.Ninja room
   - Leave other fields default for now
3. **Use a shortcode:**
   - Simple: `[nb_vdoninja_simple]` (uses your defaults)
   - Custom: `[nb_vdoninja room="MyRoom"]`
4. **Test it on a page**

That's it!
