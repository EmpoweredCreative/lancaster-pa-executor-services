# ACF JSON

Field groups saved here are loaded by ACF. The theme also writes the **Home Page Content** group here once so it matches the redesigned homepage.

**If you still see the old homepage fields (e.g. "Hero Title", "Services Preview") instead of the new tabs ("Hero & Compassionate Support", "When Things Feel Heavy", etc.):**

1. Load the site or wp-admin once (the theme will write the updated group to a JSON file in this folder).
2. In WordPress admin go to **ACF → Field Groups**.
3. Find **Home Page Content**. If it shows **Sync available**, click **Sync** to replace the old field set with the new one.
4. Edit your **front page** (the page set in Settings → Reading as Homepage); you should see the new tabs and the "Paragraph text under the heading" field under **Hero & Compassionate Support**.
