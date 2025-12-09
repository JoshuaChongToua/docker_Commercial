import { ComponentFixture, TestBed } from '@angular/core/testing';

import { AlertesCommentairesRdvComponent } from './alertes-commentaires-rdv.component';

describe('AlertesCommentairesRdvComponent', () => {
  let component: AlertesCommentairesRdvComponent;
  let fixture: ComponentFixture<AlertesCommentairesRdvComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [AlertesCommentairesRdvComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(AlertesCommentairesRdvComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
