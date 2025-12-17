import { Component } from '@angular/core';
import { RouterModule } from '@angular/router';
import {
  IonContent,
  IonHeader,
  IonIcon,
  IonItem,
  IonLabel,
  IonList,
  IonToolbar,
  IonTitle,
  IonButtons,
  IonMenuButton,
  IonBackButton,
  IonCard,
  IonImg,
  IonCardHeader,
  IonCardTitle,
  IonCardContent,
} from '@ionic/angular/standalone';
import {
  bookOutline,
  desktopOutline,
  schoolOutline,
  cogOutline,
  ribbonOutline,
  personCircleOutline,
  listOutline,
  calendarOutline,
} from 'ionicons/icons';

@Component({
  selector: 'app-academics',
  standalone: true,
  templateUrl: './academics.page.html',
  styleUrls: ['./academics.page.scss'],
  imports: [
    RouterModule,
    IonContent,
    IonHeader,
    IonToolbar,
    IonTitle,
    IonButtons,
    IonMenuButton,
    IonBackButton,
    IonList,
    IonItem,
    IonIcon,
    IonLabel,
    IonCard,
    IonImg,
    IonCardHeader,
    IonCardTitle,
    IonCardContent,
  ],
})
export class AcademicsPage {
  icons = {
    ceit: desktopOutline,
    teacherEducation: schoolOutline,
    technology: cogOutline,
    artsSciences: bookOutline,
    graduateStudies: ribbonOutline,
    registrar: personCircleOutline,
    coursesOffered: listOutline,
    calendar: calendarOutline,
  };
}
