# LargonOnManagedDevices
A guide to install Laragon on company managed devices. This is made for Truro &amp; Penwith college

# Steps to install Laragon on a IT managed device

1. Download the folder called 'laragon'
2. Place the 'laragon' folder into your documents folder.
  WARNING: Make sure this is the _local_ documents folder and not the onedrive one, to make sure of this, go through the full file path: C:/Users/YOUR_USER/Documents
3. Once the folder has coppied to the documents folder, double click on 'laragon.exe' (This may appear as just 'laragon' if you have file extensions turned off)
4. When in Laragon, click the 'start all' button and click 'close' on any popup asking for a license (you do not need one) you may have to select 'start all' again after the popup
5. To test:
  - Select the 'Web' and 'Database' buttons at the bottom within Laragon. These should open the default index page and phpmyadmin respectfully.
  - Make a folder called *htdocs* in your OneDrive and place an example php file inside it
  - On a browser, go to: `localhost/nameOfPhpFile.php`
  - **If this doesn't work** see step 6

6. The directory that Laragon looks in to check for your files SHOULD be: ~/COLLEGE_ONEDRIVE/htdocs

   **If this doesn't work, or to check what directory laragon is looking in:**

   - Go to: *C:\Users\YOUR_USER\Documents\laragon\bin\apache\httpd-[version number]\conf*
   - Open httpd.conf in a decent code editor (Make sure not to touch anything in the *original* folder as this can be used as a backup in case things go wrong) 
   - Go to where the file mentions a *DoccumentRoot* and **make sure the directory says**: *"${USERPROFILE}/OneDrive - Truro and Penwith College/htdocs"* **Make sure this is changed for both the DocumentRoot and Directory, they should be one after the other** (Typically on lines 255 & 256, the most reliable way to find them is to use `CTRL` & `F` to search for them)

   

## Logging into PHPmyAdmin:

**NOTE: The default password for phpmyadmin is:**
Username: root
Password: [LEAVE_BLANK] (Yes ha ha don't type in LEAVE_BLANK, just leave it empty)

(Also phpmyadmin may take a minute or so to startup, just be patient, make a coffee, tea or something)
