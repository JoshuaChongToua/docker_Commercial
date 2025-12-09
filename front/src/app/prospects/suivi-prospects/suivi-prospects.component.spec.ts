import { ComponentFixture, TestBed } from '@angular/core/testing';

import { SuiviProspectsComponent } from './suivi-prospects.component';

describe('SuiviProspectsComponent', () => {
  let component: SuiviProspectsComponent;
  let fixture: ComponentFixture<SuiviProspectsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [SuiviProspectsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(SuiviProspectsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
