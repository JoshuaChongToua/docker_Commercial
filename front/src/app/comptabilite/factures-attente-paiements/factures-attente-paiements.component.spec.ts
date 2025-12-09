import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FacturesAttentePaiementsComponent } from './factures-attente-paiements.component';

describe('FacturesAttentePaiementsComponent', () => {
  let component: FacturesAttentePaiementsComponent;
  let fixture: ComponentFixture<FacturesAttentePaiementsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FacturesAttentePaiementsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FacturesAttentePaiementsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
