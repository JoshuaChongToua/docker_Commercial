import { ComponentFixture, TestBed } from '@angular/core/testing';

import { ContratUrbanismeComponent } from './contrat-urbanisme.component';

describe('ContratUrbanismeComponent', () => {
  let component: ContratUrbanismeComponent;
  let fixture: ComponentFixture<ContratUrbanismeComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [ContratUrbanismeComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(ContratUrbanismeComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
