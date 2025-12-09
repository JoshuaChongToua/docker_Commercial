import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FacturesUrbaComponent } from './factures-urba.component';

describe('FacturesUrbaComponent', () => {
  let component: FacturesUrbaComponent;
  let fixture: ComponentFixture<FacturesUrbaComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FacturesUrbaComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FacturesUrbaComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
