# Sazón Perú WordPress setup

1. In a staging WordPress installation, go to **Appearance → Themes → Add New → Upload Theme**. Upload `sazon-peru-theme.zip` and activate **Sazón Perú**.
2. Under **Pages**, publish Home, Menu, Our Story, Gallery, and Visit. Use the slugs `home`, `menu`, `story`, `gallery`, and `visit`. The theme picks the layouts by slug. Leave the page bodies empty.
3. Under **Settings → Reading**, select **A static page** and set **Homepage** to Home.
4. Under **Users → Add New**, give the owner an **Editor** account.

## Owner handoff

- **Restaurant Hours** has one field per day. Change the day and select **Publish hours**.
- **Food Menu** has the existing dishes in three categories. Select **Add dish** in the right category, fill in the name and descriptions, and select **Publish menu**. Prices are optional. Use **Move up**, **Move down**, or **Remove dish** to organize the list.
- Test one hours change and one dish change on staging. Check the menu search, language switch, and mobile navigation before connecting the domain.

The theme includes the current hours and the eleven dishes as defaults. Published changes are stored in the WordPress database. The homepage's featured dishes, gallery, story, and contact details are template content.
