import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FacturesErpComponent } from './factures-erp.component';

describe('FacturesErpComponent', () => {
  let component: FacturesErpComponent;
  let fixture: ComponentFixture<FacturesErpComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FacturesErpComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FacturesErpComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
