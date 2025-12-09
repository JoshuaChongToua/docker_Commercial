import { ComponentFixture, TestBed } from '@angular/core/testing';

import { TransfertProspectToClientComponent } from './transfert-prospect-to-client.component';

describe('TransfertProspectToClientComponent', () => {
  let component: TransfertProspectToClientComponent;
  let fixture: ComponentFixture<TransfertProspectToClientComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [TransfertProspectToClientComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(TransfertProspectToClientComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
