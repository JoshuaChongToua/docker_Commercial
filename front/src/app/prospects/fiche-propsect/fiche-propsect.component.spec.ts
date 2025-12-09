import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FichePropsectComponent } from './fiche-propsect.component';

describe('FichePropsectComponent', () => {
  let component: FichePropsectComponent;
  let fixture: ComponentFixture<FichePropsectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FichePropsectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FichePropsectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
