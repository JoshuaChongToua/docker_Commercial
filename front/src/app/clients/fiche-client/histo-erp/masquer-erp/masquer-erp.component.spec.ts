import { ComponentFixture, TestBed } from '@angular/core/testing';

import { MasquerErpComponent } from './masquer-erp.component';

describe('MasquerErpComponent', () => {
  let component: MasquerErpComponent;
  let fixture: ComponentFixture<MasquerErpComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [MasquerErpComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(MasquerErpComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
