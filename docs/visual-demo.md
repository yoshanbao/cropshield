# CropShield visual demo

[Documentation index](README.md) · [Run the demo locally](demo.md)

CropShield is a responsive Laravel website for corn and eggplant monitoring and screening. These screenshots show the current prototype using sample accounts, simulated findings, and illustrative crop images.

## 1. Sign in to a workspace

Workers enter observations, owners review farm cases, and administrators manage guidance and account access.

![CropShield desktop login and responsibilities for workers, owners, and administrators](screenshots/current/01-login.png)

## 2. Record an observation on a phone

In **Check crop**, select a crop and add a photo, visible symptoms, a plant or area label, and an observation date. The mobile example shows an eggplant practice observation.

<img src="screenshots/current/02-mobile-eggplant-entry.png" alt="Mobile eggplant observation form with an illustrative leaf, crop selector, symptoms, place, and date" width="358">

## 3. Review a preliminary result and its source

The corn sample suggests **corn common rust** and is labeled **Demo result**. The Decision support panel shows the stored care and prevention guidance with its reference link. Select **Save case & start monitoring** to keep the finding with the original observation.

![Simulated corn common rust result with referenced care, prevention, and a save action](screenshots/current/03-corn-decision-support.png)

## 4. Add a follow-up and compare photos

Open the saved case, select **Add follow-up**, and record what changed and what you did. **Compare photos** displays the first and latest available images with their dates and notes. **Print summary** opens a printable record of the case and its follow-up history.

![Corn case comparison with first and latest illustrations, dates, symptoms, actions, and reported change](screenshots/current/04-follow-up-comparison.png)

## 5. Review the guidance library

Administrators maintain the disease references used by the prototype. The starter library covers **corn common rust** and **eggplant Cercospora leaf spot**.

![Administrator guidance library showing the two starter disease references and their source-check status](screenshots/current/05-admin-library.png)
